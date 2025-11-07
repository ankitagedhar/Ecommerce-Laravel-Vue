<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseManager;
use App\Helpers\TokenAuth;
use App\Models\ProductOverview;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductOverviewRequest;
use App\Http\Requests\UpdateProductOverviewRequest;

class ProductOverviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    private function uploadProductImage($request, $image)
    {
        if ($request->hasFile($image)) {
            $thumbnail = $request->file($image);
            $thumbnail_name = time() . '-' . rand(1000, 9999) . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move(public_path('uploads/images'), $thumbnail_name);
            return 'uploads/images/' . $thumbnail_name;
        }
    }
    private function unlinkOldImg($oldRes, $thumbnail)
    {
        if ($oldRes->$thumbnail && file_exists(public_path($oldRes->$thumbnail))) {
            unlink(public_path($oldRes->$thumbnail));
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductOverviewRequest $request)
    {
        try {
            $is_admin = TokenAuth::isAdmin(request());

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }

            $productData = $request->all();

            $productData['img1'] = $this->uploadProductImage($request, 'img1');
            $productData['img2'] = $this->uploadProductImage($request, 'img2');
            $productData['img3'] = $this->uploadProductImage($request, 'img3');
            $productData['img4'] = $this->uploadProductImage($request, 'img4');

            $ProductOverview = ProductOverview::create($productData);

            if (!$ProductOverview) {
                return ResponseManager::sendError('Failed to create product detail', null, 500);
            }

            return ResponseManager::sendSuccess('Product detail created successfully', $ProductOverview, 201);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to create product detail', $th->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductOverview $ProductOverview)
    {
        try {
            $ProductOverview = ProductOverview::with('product', 'product.brand', 'product.category')->find($ProductOverview->id);
            return ResponseManager::sendSuccess('Product detail retrieved successfully', $ProductOverview, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to get product detail', $th->getMessage(), 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductOverview $ProductOverview)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductOverviewRequest $request, ProductOverview $ProductOverview)
    {
        try {
            $is_admin = TokenAuth::isAdmin(request());

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }

            $productData = $request->all();

            if ($request->hasFile('img1')) {
                $productData['img1'] = $this->uploadProductImage($request, 'img1');
                $this->unlinkOldImg($ProductOverview, 'img1');
            } else {
                $productData['img1'] = $ProductOverview->img1;
            }

            if ($request->hasFile('img2')) {
                $productData['img2'] = $this->uploadProductImage($request, 'img2');
                $this->unlinkOldImg($ProductOverview, 'img2');
            } else {
                $productData['img2'] = $ProductOverview->img2;
            }

            if ($request->hasFile('img3')) {
                $productData['img3'] = $this->uploadProductImage($request, 'img3');
                $this->unlinkOldImg($ProductOverview, 'img3');
            } else {
                $productData['img3'] = $ProductOverview->img3;
            }

            if ($request->hasFile('img4')) {
                $productData['img4'] = $this->uploadProductImage($request, 'img4');
                $this->unlinkOldImg($ProductOverview, 'img4');
            } else {
                $productData['img4'] = $ProductOverview->img4;
            }

            $ProductOverview->update($productData);

            return ResponseManager::sendSuccess('Product detail updated successfully', $ProductOverview, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to update product detail', $th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductOverview $ProductOverview)
    {
        try {
            $is_admin = TokenAuth::isAdmin(request());

            if (!$is_admin) {
                return ResponseManager::sendError('You are not authorized to perform this action', null, 403);
            }

            $this->unlinkOldImg($ProductOverview, 'img1');
            $this->unlinkOldImg($ProductOverview, 'img2');
            $this->unlinkOldImg($ProductOverview, 'img3');
            $this->unlinkOldImg($ProductOverview, 'img4');
            $ProductOverview->delete();

            return ResponseManager::sendSuccess('Product detail deleted successfully', null, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to delete product detail', $th->getMessage(), 500);
        }
    }
}