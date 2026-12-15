<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function cart()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $total = 0;

        foreach ($cart as $menuId => $qty) {
            if (isset($menus[$menuId]) && $qty > 0) {
                $menu = $menus[$menuId];
                $subtotal = $menu->price * $qty;
                $total += $subtotal;
                $items[] = [
                    'menu' => $menu,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('orders.cart', compact('items', 'total'));
    }

    public function addToCart(Menu $menu)
    {
        if (!$menu->is_available) {
            return back()->with('error', 'Menu sedang habis.');
        }
        $cart = session('cart', []);
        $cart[$menu->id] = ($cart[$menu->id] ?? 0) + 1;
        session(['cart' => $cart]);

        return back()->with('success', 'Masuk keranjang.');
    }

    public function updateCart(Request $request, Menu $menu)
    {
        $delta = (int) $request->input('delta', 0);
        $cart = session('cart', []);
        $next = ($cart[$menu->id] ?? 0) + $delta;

        if ($next < 1) {
            unset($cart[$menu->id]);
        } else {
            $cart[$menu->id] = $next;
        }

        session(['cart' => $cart]);
        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'table_number' => ['required', 'integer', 'min:1', 'max:99'],
            'note' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'in:tunai,qris,transfer'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Keranjang kosong.');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $orderItems = [];
        $total = 0;

        foreach ($cart as $menuId => $qty) {
            if (isset($menus[$menuId]) && $qty > 0) {
                $menu = $menus[$menuId];
                $subtotal = $menu->price * $qty;
                $total += $subtotal;
                $orderItems[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($orderItems)) {
            return redirect()->route('menu')->with('error', 'Tidak ada item valid di keranjang.');
        }

        $order = DB::transaction(function () use ($request, $data, $orderItems, $total) {
            $nextNumber = ((int) Order::max('id')) + 101;
            $order = Order::create([
                'order_code' => 'PSN-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT),
                'user_id' => $request->user()->id,
                'table_number' => $data['table_number'],
                'note' => isset($data['note']) ? trim($data['note']) : null,
                'total_amount' => $total,
                'status' => 0,
                'payment_method' => $data['payment_method'],
                'payment_status' => 0,
                'is_archived' => false,
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('payment', $order)->with('success', 'Pesanan terkirim. Lanjut ke pembayaran.');
    }

    public function history(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }

    public function payment(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }
        $order->load('items');

        return view('orders.payment', compact('order'));
    }

    public function markPaid(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }
        if ($order->payment_status === 0) {
            $order->update(['payment_status' => 1]);
        }

        return back()->with('success', 'Menunggu verifikasi kasir.');
    }

    public function receipt(Request $request, Order $order)
    {
        $user = $request->user();
        $isStaff = in_array($user->role, ['admin', 'manajer', 'kasir'], true);
        if ($order->payment_status < 2 || (!$isStaff && $order->user_id !== $user->id)) {
            return back()->with('error', 'Struk hanya ada untuk pesanan yang sudah lunas.');
        }

        $order->load(['items', 'user', 'cashier']);
        return view('orders.receipt', compact('order'));
    }

    public function manageOrders(Request $request)
    {
        $user = $request->user();
        $stf = in_array($user->role, ['admin', 'manajer'], true);
        $ar = $stf && (int) $request->query('tab', 0) === 1;
        $pf = (int) $request->query('status', -1);

        $archivedCount = Order::where('is_archived', true)->count();

        $query = Order::with(['items', 'user'])->latest();
        if ($ar) {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false);
            if ($pf >= 0) {
                $query->where('status', $pf);
            }
        }

        $orders = $query->get();

        return view('orders.manage', compact('orders', 'ar', 'pf', 'archivedCount', 'stf'));
    }

    public function confirmPayment(Order $order)
    {
        $order->update(['payment_status' => 2]);
        return back()->with('success', 'Pembayaran dikonfirmasi.');
    }

    public function advanceStatus(Request $request, Order $order)
    {
        if ($order->status >= 2) {
            return back();
        }
        if ($order->status === 1 && $order->payment_status < 2) {
            return back()->with('error', 'Konfirmasi bayar dulu sebelum menyelesaikan pesanan.');
        }

        $order->update([
            'status' => $order->status + 1,
            'cashier_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function toggleArchive(Request $request, Order $order)
    {
        $archive = (bool) $request->input('archive', true);
        if ($archive && !($order->status === 2 && $order->payment_status === 2)) {
            return back()->with('error', 'Hanya pesanan selesai dan lunas yang bisa diarsipkan.');
        }

        $order->update([
            'is_archived' => $archive,
            'archived_at' => $archive ? now() : null,
        ]);

        return back()->with('success', $archive ? 'Pesanan diarsipkan.' : 'Pesanan dikembalikan ke daftar aktif.');
    }

    public function bulkArchive(Request $request)
    {
        $days = max(0, (int) $request->input('days', 7));
        $query = Order::where('is_archived', false)
            ->where('status', 2)
            ->where('payment_status', 2);

        if ($days > 0) {
            $query->where('created_at', '<', now()->subDays($days));
        }

        $count = $query->update([
            'is_archived' => true,
            'archived_at' => now(),
        ]);

        return back()->with('success', $count . ' pesanan diarsipkan.');
    }
}