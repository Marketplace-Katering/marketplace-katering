<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function dashboard()
    {
        return view('customer.dashboard');
    }

    public function showAllMenu()
    {
        $menus = Menu::all();
        return view('customer.menu', compact('menus'));
    }

    public function showDetailMenu($id)
    {
        $menu = Menu::findOrFail($id);

        return view('customer.detailMenu', compact('menu'));
    }

    public function orderMenu(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'delivery_date' => 'required|date|after_or_equal:today'
        ]);

        // dd($request->all());

        DB::beginTransaction();

        try {

            $menu = Menu::with('merchant')->findOrFail($request->menu_id);

            $subtotal = $menu->price * $request->quantity;

            // 1️⃣ Buat Order
            $order = Order::create([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'customer_id' => auth()->id(),
                'merchant_id' => $menu->merchant->id,
                'delivery_date' => $request->delivery_date,
                'total_price' => $subtotal,
                'status' => 'pending'
            ]);

            // 2️⃣ Buat Order Item
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'quantity' => $request->quantity,
                'price' => $menu->price,
                'subtotal' => $subtotal
            ]);

            DB::commit();

            return back()->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function showOrders()
    {
        $orders = Order::with(['items.menu'])
            ->where('customer_id', auth()->id())
            ->latest()
            ->get();
        return view('customer.order', compact('orders'));
    }

    public function invoice($id)
    {
        $order = Order::with(['items.menu'])
            ->findOrFail($id);

        // Mengembalikan data dalam bentuk JSON agar bisa dibaca JavaScript
        return response()->json($order);
    }
}
