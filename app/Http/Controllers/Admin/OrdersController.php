<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\Shiprocket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrdersController extends Controller
{
    public function AllOrders(Request $request)
    {
        $orders = Order::with('user:id,name')->withCount('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('payment_method'), fn ($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->payment_status))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('order_number', 'like', $s)
                    ->orWhere('customer_email', 'like', $s)
                    ->orWhere('customer_phone', 'like', $s)
                    ->orWhere('awb_code', 'like', $s)
                    ->orWhere('billing_address->name', 'like', $s));
            })
            ->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Order::where('status', '!=', 'pending')->count(),
            'placed' => Order::where('status', 'placed')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function OrdersDetails($id)
    {
        $order = Order::with(['items.product:id,slug', 'user'])->findOrFail($id);

        return view('admin.orders.order-details', compact('order'));
    }

    public function OrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(['pending', 'paid', 'failed', 'refunded'])],
        ]);

        // COD ka paisa delivery pe mila
        if ($data['payment_status'] === 'paid' && ! $order->paid_at) {
            $data['paid_at'] = now();
        }
        $order->update($data);

        return back()->with('success', 'Order update ho gaya.');
    }

    public function OrderShiprocket(OrderService $orders, $id)
    {
        $order = Order::findOrFail($id);
        if ($order->shiprocket_order_id) {
            return back()->with('error', 'Ye order pehle se Shiprocket pe hai.');
        }

        return $orders->pushToShiprocket($order)
            ? back()->with('success', 'Order Shiprocket pe ban gaya.')
            : back()->with('error', 'Shiprocket error: ' . $order->fresh()->shiprocket_error);
    }

    public function OrderTrack(Shiprocket $shiprocket, $id)
    {
        $order = Order::findOrFail($id);
        if (! $order->shiprocket_shipment_id || ! $shiprocket->isConfigured()) {
            return back()->with('error', 'Shipment nahi hai ya Shiprocket configure nahi hai.');
        }

        try {
            $shiprocket->track($order);
        } catch (\Throwable $e) {
            return back()->with('error', 'Tracking error: ' . $e->getMessage());
        }

        return back()->with('success', 'Tracking update ho gayi.');
    }
}
