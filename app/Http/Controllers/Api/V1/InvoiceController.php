<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Cart;
use App\Models\Invoice;
use App\Helpers\TokenAuth;
use Illuminate\Http\Request;
use App\Helpers\ResponseManager;
use App\Models\CustomerRecord;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\InvoiceProduct;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $InvoiceData = Invoice::where('customer_id', TokenAuth::getCustomerId($request))->get();
        return ResponseManager::sendSuccess('Invoice list', $InvoiceData, 200);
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
    public function store(StoreInvoiceRequest $request)
    {
        try {
            DB::beginTransaction();

            // Get the customer id from the request
            $customer_id = TokenAuth::getCustomerId($request);

            // Get customer details
            $customer_details = CustomerRecord::where('id', $customer_id)->first();
            if (!$customer_details) {
                return ResponseManager::sendError('Customer profile not found', null, 404);
            }

            $customer_info = [
                'name' => $customer_details->cus_name,
                'phone' => $customer_details->cus_phone,
                'address' => $customer_details->cus_add,
                'city' => $customer_details->cus_city,
                'state' => $customer_details->cus_state,
                'country' => $customer_details->cus_country,
                'postCode' => $customer_details->cus_postcode,
            ];

            $ship_info = [
                'name' => $customer_details->ship_name,
                'phone' => $customer_details->ship_phone,
                'address' => $customer_details->ship_add,
                'city' => $customer_details->ship_city,
                'state' => $customer_details->ship_state,
                'country' => $customer_details->ship_country,
                'postCode' => $customer_details->ship_postcode,
            ];

            // Get user email
            $user_email = $customer_details->user->email;

            // Generating invoice details
            $transaction_id = uniqid();
            $delivery_status = 'Pending';
            $payment_status = 'Pending';

            // Fetch cart items
            $cartItems = Cart::where('customer_id', $customer_id)->with('product.category', 'product.brand')->get();
            if ($cartItems->isEmpty()) {
                return ResponseManager::sendError('Cart is empty', null, 400);
            }

            $total_amount = 0;
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $productPrice = $product->is_discount ? $product->discount_price : $product->price;
                $total_amount += $productPrice * $cartItem->quantity;
            }

            // VAT calculation
            $vat = 3; // 3%
            $vat_amount = ($total_amount * $vat) / 100;
            $payable_amount = $total_amount + $vat_amount;

            // Create invoice
            $invoice = Invoice::create([
                'total' => $total_amount,
                'vat' => $vat_amount,
                'payable' => $payable_amount,
                'cus_details' => json_encode($customer_info),
                'ship_details' => json_encode($ship_info),
                'tran_id' => $transaction_id,
                'delivery_status' => $delivery_status,
                'payment_status' => $payment_status,
                'customer_id' => $customer_id,
            ]);

            if (!$invoice) {
                DB::rollBack();
                return ResponseManager::sendError('Failed to create invoice', null, 500);
            }

            // Create invoice products
            foreach ($cartItems as $cartItem) {
                InvoiceProduct::create([
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                    'product_id' => $cartItem->product_id,
                    'invoice_id' => $invoice->id,
                ]);
            }

            // ----------------------
            // Stripe Payment Setup
            // ----------------------
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $line_items = [];
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $price = $product->is_discount ? $product->discount_price : $product->price;

                $line_items[] = [
                    'price_data' => [
                        'currency' => 'usd', // change if needed
                        'product_data' => [
                            'name' => $product->title,
                            
                        ],
                        'unit_amount' => $price * 100, // Stripe expects cents
                    ],
                    'quantity' => $cartItem->quantity,
                ];
            }

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $line_items,
                'mode' => 'payment',
                'customer_email' => $user_email,
                'success_url' => route('stripe.success', ['invoice' => $invoice->id]),
                'cancel_url' => route('stripe.cancel', ['invoice' => $invoice->id]),
            ]);

            $InvoiceData = [
                'payment_url' => $session->url,
                'payable' => $payable_amount,
                'vat' => $vat_amount,
                'total' => $total_amount,
            ];

            DB::commit();
            return ResponseManager::sendSuccess('Invoice created successfully', $InvoiceData, 201);

        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseManager::sendError('Internal server error, during Invoice Creation', $th->getMessage(), 500);
        }
    }

    public function stripeSuccess(Invoice $invoice)
    {
        $invoice->update(['payment_status' => 'Paid']);
        ResponseManager::sendSuccess('Payment successful', $invoice, 200);
    }

    public function stripeCancel(Invoice $invoice)
    {
        return ResponseManager::sendError('Payment cancelled', null, 400);
    }


    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        // Get the customer id from the request
        $customer_id = TokenAuth::getCustomerId(request());


        $invoice = Invoice::where('id', $invoice->id)->where('customer_id', $customer_id)->with('invoiceProducts', 'invoiceProducts.product')->get();
        return ResponseManager::sendSuccess('Invoice details', $invoice, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}