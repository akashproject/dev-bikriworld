<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        try {
            $query = Order::with(['user', 'orderItems'])->latest();

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('order_id', 'like', "%{$search}%")
                      ->orWhere('payment_mode', 'like', "%{$search}%")
                      ->orWhereHas('user', function($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                      });
                });
            }

            $orders = $query->paginate(15)->withQueryString();

            // Statistics
            $totalCount = Order::count();
            $pendingCount = Order::where('status', 'pending')->count();
            $successCount = Order::where('status', 'success')->count();
            $failedCount = Order::where('status', 'failed')->count();
            $buyCount = Order::where('type', 'buy')->count();
            $sellCount = Order::where('type', 'sell')->count();

            return view('administrator.orders.index', compact(
                'orders',
                'totalCount',
                'pendingCount',
                'successCount',
                'failedCount',
                'buyCount',
                'sellCount'
            ));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error loading orders: ' . $e->getMessage());
        }
    }

    /**
     * Filter orders by status or type.
     */
    public function filterOrder($status)
    {
        try {
            $query = Order::with(['user', 'orderItems'])->latest();

            if (in_array($status, ['pending', 'success', 'failed'])) {
                $query->where('status', $status);
            } elseif (in_array($status, ['buy', 'sell'])) {
                $query->where('type', $status);
            }

            $orders = $query->paginate(15)->withQueryString();

            $totalCount = Order::count();
            $pendingCount = Order::where('status', 'pending')->count();
            $successCount = Order::where('status', 'success')->count();
            $failedCount = Order::where('status', 'failed')->count();
            $buyCount = Order::where('type', 'buy')->count();
            $sellCount = Order::where('type', 'sell')->count();

            return view('administrator.orders.index', compact(
                'orders',
                'totalCount',
                'pendingCount',
                'successCount',
                'failedCount',
                'buyCount',
                'sellCount',
                'status'
            ));

        } catch (\Exception $e) {
            return redirect()->route('admin-orders')->with('error', 'Error filtering orders.');
        }
    }

    /**
     * Display details of a single order.
     */
    public function show($uuid)
    {
        try {
            $order = Order::with(['user', 'orderItems.item', 'orderItems.variation'])->where('uuid', $uuid)->firstOrFail();
            $orderItems = $order->orderItems;
            
            return view('administrator.orders.show', compact('order', 'orderItems'));

        } catch (\Exception $e) {
            return redirect()->route('admin-orders')->with('error', 'Order not found.');
        }
    }
}
