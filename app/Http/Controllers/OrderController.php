<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('orderItems')->get();

        return ResponseHelper::success(
            'Orders has been successfully retrieved',
            OrderResource::collection($orders)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateOrderRequest $request)
    {
        $order = $request->validated();

        $orderModel = DB::transaction(function () use ($order) {

            $orderModel = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $order['customer_name'],
                'customer_email' => $order['customer_email'],
                'status' => 'pending',
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($order['items'] as $index => $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('status', 'active')
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        "items.$index.product_id" => "Product is inactive or unavailable",
                    ]);
                }

                $subtotal = $product->price * $item['qty'];

                $orderModel->orderItems()->create([
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $orderModel->update([
                'total_price' => $total,
            ]);

            return $orderModel->load('orderItems.product');
        });

        return ResponseHelper::success(
            'Orders has been successfully created',
            new OrderResource($orderModel->load('orderItems.product')),
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return ResponseHelper::success(
            'Order detail has been successfully retrived',
            new OrderResource($order->load('orderItems'))
        );
    }
}
