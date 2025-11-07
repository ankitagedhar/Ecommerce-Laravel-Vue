<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseManager;
use App\Helpers\TokenAuth;
use App\Models\CustomerRecord;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRecordRequest;
use App\Http\Requests\UpdateCustomerRecordRequest;

class CustomerRecordController extends Controller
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRecordRequest $request)
    {
        try {
            // get the user id from the request
            $user_id = TokenAuth::getUserId($request);

            // merge the user id with the request customerData
            $customerData = $request->merge(['user_id' => $user_id])->all();

            $isExits = CustomerRecord::where('user_id', $user_id)->first();
            if ($isExits) {
                return ResponseManager::sendError('Customer profile already exists, use Patch|Put For update profile', null, 400);
            }

            // create a new customer profile
            $customerRecord = CustomerRecord::create($customerData);

            if (!$customerRecord) {
                return ResponseManager::sendError('Failed to create customer profile', null, 500);
            }
            return ResponseManager::sendSuccess('Customer profile created successfully', $customerRecord, 201);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to create customer profile', $th->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerRecord $customerRecord)
    {
        try {
            $user_id = TokenAuth::getUserId(request());
            $customerRecord = CustomerRecord::where('user_id', $user_id)->first();
            if (!$customerRecord) {
                return ResponseManager::sendError('Forbidden', null, 403);
            }
            return ResponseManager::sendSuccess('Customer profile retrieved successfully', $customerRecord, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to retrieve customer profile', $th->getMessage(), 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerRecord $customerRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRecordRequest $request, CustomerRecord $customerRecord)
    {
        try {
            $user_id = TokenAuth::getUserId(request());
            $customerRecord = CustomerRecord::where('user_id', $user_id)->first();
            if (!$customerRecord) {
                return ResponseManager::sendError('Forbidden', null, 403);
            }

            $customerData = $request->all();
            $customerRecord->update($customerData);

            return ResponseManager::sendSuccess('Customer profile updated successfully', $customerRecord, 200);
        } catch (\Throwable $th) {
            return ResponseManager::sendError('Failed to update customer profile', $th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerRecord $customerRecord)
    {
        //
    }
}