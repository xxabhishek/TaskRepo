<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\StoreSellerRequest;
use App\Models\Product;
use App\Models\ProductBrand;
use App\Models\Seller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use League\Config\Exception\ValidationException;

class SellerApiController extends Controller
{
    public function store(StoreSellerRequest $request)
    {
        try {
            $validated = $request->validated();

            $seller = Seller::create([
                'name'       => $validated['name'],
                'email'      => $validated['email'],
                'mobile_no'  => $validated['mobile_no'] ?? null,
                'country'    => $validated['country'],
                'state'      => $validated['state'],
                'skills'     => $validated['skills'],
                'password'   => Hash::make($validated['password']),
            ]);

            $token = $seller->createToken('seller-token')->plainTextToken;

            return response()->json([
                'message' => 'Seller registered successfully',
                'seller'  => [
                    'id'        => $seller->id,
                    'name'      => $seller->name,
                    'email'     => $seller->email,
                    'mobile_no' => $seller->mobile_no,
                    'country'   => $seller->country,
                    'state'     => $seller->state,
                    'skills'    => $seller->skills,
                    'token'     => $token ?? null,
                    // 'token'     => $token ?? null,
                ]
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request){
     $perPage = $request->input('per_page', 10); // default 10
    $sellers = Seller::paginate($perPage);
        return response()->json([
            'message'=>'seller list fetched successfully!',
            'data'   => $sellers->items(),
            'paginanation'=>[
                'current_page' => $sellers->currentPage(),
                'total_pages'  => $sellers->lastPage(),
            'per_page'     => $sellers->perPage(),
            'total'        => $sellers->total(),
            'next_page_url'=> $sellers->nextPageUrl(),
            'prev_page_url'=> $sellers->previousPageUrl(),
            ]
            ]);
    }

    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $seller = Seller::where('email',$request->email)->first();
        if(!$seller){
            return response()->json([
                'message'=> 'Invalid Credentials']);
        }
        $tiken = $seller->createToken('Seler Auth Token')->plainTextToken;
        return response()->json([
            'message'=>'seller logged in',
            'access_token' => $tiken,
            'user' => [
                'id'=>$seller->id,
                'name'=>$seller->name,
                'email'=>$seller->email,
                'role'=>'seller'
            ]
        ]);
    }

    public function addProduct(StoreProductRequest $request)
{
    // dd($request->all());
    try {
        $validated = $request->validated();

        $seller = auth('sanctum')->user();
// dd($request->$seller);
        $product = Product::create([
            'seller_id'   => $seller->id,
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);
// dd($product);
        foreach ($validated['brands'] as $brand) {
            $imagePath = null;

            // Image upload
            if (isset($brand['image']) && $brand['image'] instanceof \Illuminate\Http\UploadedFile) {
                $imagePath = $brand['image']->store('product-brands', 'public');
            }

            ProductBrand::create([
                'product_id'  => $product->id,
                'brand_name'  => $brand['brand_name'],
                'detail'      => $brand['detail'] ?? null,
                'image'       => $imagePath,
                'price'       => $brand['price'],
            ]);
        }


        $product->load('brands');

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error!check details.',
            'error'        => $e->getMessage(),
        'file'         => $e->getFile(),
        'line'         => $e->getLine(),
        'trace'        => $e->getTraceAsString()
        ], 500);
    }
}

public function listProduct(Request $request){
    // dd($request->all());
    $perPage = $request->input('per_page',10);

    $products = Product::where('seller_id',auth('sanctun')->id())
               ->with('brands')
               ->paginate($perPage);

    $products->getCollection()->transform(function ($product){
        $product->pdf_url = route('seller.product.pdf',$product->id);
        return $product;
    });
    return response()->json([
        'message'=> 'retived seller products successfully!',
        'data'=>$products->items(),
        'pagination' => [
            'current_page' => $products->currentPage(),
            'last_page'    => $products->lastPage(),
            'per_page'     => $products->perPage(),
            'total'        => $products->total(),
            'next_page_url'=> $products->nextPageUrl(),
            'prev_page_url'=> $products->previousPageUrl(),
        ]
    ]);

}

public function productPdf(Product $product)
{
    if ($product->seller_id !== auth('sanctum')->id()) {
        return response()->json(['message' => 'u dont have permission'], 403);
    }

    // Total price calculation
    $totalPrice = $product->brands->sum('price');

    $pdf = Pdf::loadView('pdf.product-details', [
        'product'    => $product,
        'totalPrice' => $totalPrice,
    ]);

    return $pdf->download('product-' . $product->id . '.pdf');
}
public function deleteProduct($id)
{
    // dd('deleting route called'.$id);
    try {
        $seller = auth('sanctum')->user();
// dd($seller);
        // Find product
        $product = Product::find($id);
// dd($product);
        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        // Check ownership
        if ($product->seller_id != $seller->id) {
            return response()->json([
                'message' => 'You can delete only your own product'
            ], 403);
        }

        // Delete product
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
