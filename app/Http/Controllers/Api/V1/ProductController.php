<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseManager;
use App\Helpers\TokenAuth;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|integer',
            'remark' => 'nullable|string',
            'brand_id' => 'nullable|string',
        ]);

        $catId = $request->input('category_id');
        $tag = $request->input('remark');
        $brandId = $request->input('brand_id');

        if ($catId) {
            $items = Product::with(['brand', 'category', 'productOverview:id,product_id'])
                ->where('category_id', $catId)
                ->get();
        } elseif ($tag) {
            $items = Product::with(['brand', 'category', 'productOverview:id,product_id'])
                ->where('remark', 'like', "%{$tag}%")
                ->get();
        } elseif ($brandId) {
            $items = Product::with(['brand', 'category', 'productOverview:id,product_id'])
                ->where('brand_id', $brandId)
                ->get();
        } else {
            $items = Product::with(['brand', 'category', 'productOverview:id,product_id'])->get();
        }

        return ResponseManager::sendSuccess('Products retrieved successfully', $items, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        try {
            $is_admin = TokenAuth::isAdmin($request);

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }

            $productData = $request->all();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/images'), $image_name);
                $productData['image'] = 'uploads/images/' . $image_name;
            }

            $product = Product::create($productData);
            if (!$product) {
                return ResponseManager::sendError('Failed to create product', null, 500);
            }

            return ResponseManager::sendSuccess('Product created successfully', $product, 201);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to create product', $th->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        try {
            $productData = Product::with('brand', 'category', 'productOverview')->find($product->id);
            if (!$productData) {
                return ResponseManager::sendError('Product not found', null, 404);
            }
            return ResponseManager::sendSuccess('Product retrieved successfully', $productData, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to retrieve product', $th->getMessage(), 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $is_admin = TokenAuth::isAdmin($request);

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }

            $productData = $request->all();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/images'), $image_name);
                $productData['image'] = 'uploads/images/' . $image_name;
                if ($product->image && file_exists(public_path($product->image))) {
                    unlink(public_path($product->image));
                }
            } else {
                $productData['image'] = $product->image;
            }

            $product->update($productData);
            if (!$product) {
                return ResponseManager::sendError('Failed to update product', null, 500);
            }

            return ResponseManager::sendSuccess('Product updated successfully', $product, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to update product', $th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            $is_admin = TokenAuth::isAdmin(request());

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            $product->delete();
            return ResponseManager::sendSuccess('Product deleted successfully', null, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to delete product', $th->getMessage(), 500);
        }
    }
}