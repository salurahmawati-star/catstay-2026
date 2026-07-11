<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Daftar pesanan customer
     */
    public function index()
    {
        $orders = Order::with('cat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('frontend.customer.orders.index', compact('orders'));
    }

    /**
     * Detail pesanan
     */
    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load([
            'cat',
            'orderDetails.service',
        ]);

        return view(
            'frontend.customer.orders.show',
            compact('order')
        );
    }

    public function payment(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        return view(
            'frontend.customer.orders.payment',
            compact('order')
        );
    }

    public function storePayment(Request $request, Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $request->validate([
            'payment_method' => 'required',
            'payment_proof' => 'required|image|max:2048',
        ]);

        $proof = $request->file('payment_proof')
            ->store('payments', 'public');

        Payment::updateOrCreate(
            [
                'order_id' => $order->id,
            ],
            [
                'payment_method' => $request->payment_method,
                'amount' => $order->total_amount,
                'payment_proof' => $proof,
                'status' => 'pending',
                'paid_at' => now(),
            ]
        );

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    /**
     * Form buat pesanan
     */
    public function create()
    {
        $cats = Cat::where('user_id', Auth::id())->get();

        $services = Service::where('is_active', true)->get();

        return view('frontend.customer.orders.create', compact(
            'cats',
            'services'
        ));
    }

    /**
     * Simpan pesanan
     */
    public function store(Request $request)
    {
        $request->validate([
            'cat_id' => ['required', 'exists:cats,id'],
            'service_id' => ['required', 'exists:services,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'pickup_location' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
        ]);

        $service = Service::findOrFail($request->service_id);

        $days = Carbon::parse($request->check_in_date)
            ->diffInDays(Carbon::parse($request->check_out_date));

        if ($days <= 0) {
            $days = 1;
        }

        $subtotal = $service->price_per_day * $days;

        $order = Order::create([
            'user_id' => Auth::id(),
            'cat_id' => $request->cat_id,
            'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'pickup_location' => $request->pickup_location,
            'note' => $request->note,
            'subtotal' => $subtotal,
            'additional_fee' => 0,
            'total_amount' => $subtotal,
            'status' => 'pending',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'days' => $days,
            'price_per_day' => $service->price_per_day,
            'subtotal' => $subtotal,
            'note' => $request->note,
        ]);

        return redirect()
            ->route('customer.orders')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}