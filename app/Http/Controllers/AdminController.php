<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today()->toDateString();

        $todayOrders = Order::whereDate('created_at', $today)->get();
        $todayRevenue = $todayOrders->where('status', 2)->where('payment_status', 2)->sum('total_amount');
        $pendingCount = Order::where('status', '<', 2)->count();

        $topItem = OrderItem::selectRaw('menu_name, SUM(qty) as total_qty')
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->first();
        $topMenu = $topItem->menu_name ?? '-';

        $days = [];
        $maxVal = 1;
        for ($d = 6; $d >= 0; $d--) {
            $date = Carbon::today()->subDays($d);
            $val = (int) Order::where('status', 2)
                ->where('payment_status', 2)
                ->whereDate('created_at', $date->toDateString())
                ->sum('total_amount');
            $maxVal = max($maxVal, $val);
            $days[] = [
                'date' => $date->toDateString(),
                'label' => $date->locale('id')->translatedFormat('D, j'),
                'value' => $val,
                'is_today' => $d === 0,
            ];
        }

        return view('admin.dashboard', compact('todayOrders', 'todayRevenue', 'pendingCount', 'topMenu', 'days', 'maxVal'));
    }

    public function report(Request $request)
    {
        $from = $request->query('from', Carbon::today()->subDays(6)->toDateString());
        $to = $request->query('to', Carbon::today()->toDateString());
        $selectedDay = $request->query('day', '');
        $sortDir = $request->query('sort', 'asc') === 'desc' ? 'desc' : 'asc';

        $ordersQuery = Order::with(['items', 'user', 'cashier'])
            ->where('status', 2)
            ->where('payment_status', 2)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $allOrders = (clone $ordersQuery)->orderBy('created_at', 'asc')->get();

        $totalRevenue = (int) $allOrders->sum('total_amount');
        $completedCount = $allOrders->count();

        $startDate = Carbon::parse($from);
        $endDate = Carbon::parse($to);
        $numDays = max(1, $startDate->diffInDays($endDate) + 1);
        $avgPerDay = (int) round($totalRevenue / $numDays);

        $itemTotals = [];
        foreach ($allOrders as $ord) {
            foreach ($ord->items as $it) {
                $itemTotals[$it->menu_name] = ($itemTotals[$it->menu_name] ?? 0) + $it->qty;
            }
        }
        arsort($itemTotals);
        $topMenu = array_key_first($itemTotals) ?? '-';

        $dailyChart = [];
        $maxChart = 1;
        $cursor = $startDate->copy();
        while ($cursor->lte($endDate)) {
            $k = $cursor->toDateString();
            $dayOrders = $allOrders->filter(fn ($o) => $o->created_at->toDateString() === $k);
            $v = (int) $dayOrders->sum('total_amount');
            $maxChart = max($maxChart, $v);
            $dailyChart[] = [
                'date' => $k,
                'label' => $cursor->locale('id')->translatedFormat('j M'),
                'full_label' => $cursor->locale('id')->translatedFormat('l, j F Y'),
                'value' => $v,
                'count' => $dayOrders->count(),
            ];
            $cursor->addDay();
        }

        $tableOrders = $allOrders->when($selectedDay !== '', fn ($col) => $col->filter(fn ($o) => $o->created_at->toDateString() === $selectedDay));
        if ($sortDir === 'desc') {
            $tableOrders = $tableOrders->sortByDesc('created_at');
        } else {
            $tableOrders = $tableOrders->sortBy('created_at');
        }

        return view('admin.report', compact(
            'from', 'to', 'selectedDay', 'sortDir',
            'totalRevenue', 'completedCount', 'avgPerDay', 'topMenu',
            'dailyChart', 'maxChart', 'tableOrders'
        ));
    }

    public function menus()
    {
        $menus = Menu::with('category')->orderBy('id')->get();
        $categories = Category::orderBy('id')->get();
        return view('admin.menus', compact('menus', 'categories'));
    }

    public function storeMenu(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'is_available' => ['nullable'],
        ]);

        $imagePath = $data['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('menus', 'public');
        }

        Menu::create([
            'name' => trim($data['name']),
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'emoji' => trim($data['emoji'] ?? '') ?: '☕',
            'image_path' => $imagePath,
            'is_available' => $request->has('is_available'),
        ]);

        return back()->with('success', 'Menu disimpan.');
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'remove_image' => ['nullable'],
            'is_available' => ['nullable'],
        ]);

        $imagePath = $menu->image_path;

        if ($request->has('remove_image')) {
            if ($imagePath && !str_starts_with($imagePath, 'http')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image_file')) {
            if ($imagePath && !str_starts_with($imagePath, 'http')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image_file')->store('menus', 'public');
        } elseif (!empty($data['image_url'])) {
            $imagePath = trim($data['image_url']);
        }

        $menu->update([
            'name' => trim($data['name']),
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'emoji' => trim($data['emoji'] ?? '') ?: '☕',
            'image_path' => $imagePath,
            'is_available' => $request->has('is_available'),
        ]);

        return back()->with('success', 'Menu diperbarui.');
    }

    public function destroyMenu(Menu $menu)
    {
        if ($menu->image_path && !str_starts_with($menu->image_path, 'http')) {
            Storage::disk('public')->delete($menu->image_path);
        }
        $menu->delete();

        return back()->with('success', 'Menu dihapus.');
    }

    public function categories()
    {
        $categories = Category::withCount('menus')->orderBy('id')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:30', 'unique:categories,name'],
        ]);

        Category::create(['name' => trim($data['name'])]);
        return back()->with('success', 'Kategori disimpan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:30', 'unique:categories,name,' . $category->id],
        ]);

        $category->update(['name' => trim($data['name'])]);
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->menus()->exists()) {
            return back()->with('error', 'Kategori masih dipakai menu. Pindahkan menunya dulu.');
        }
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    public function users()
    {
        $users = User::orderBy('id')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,manajer,kasir,pengguna'],
            'is_active' => ['nullable'],
        ]);

        User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Akun disimpan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,manajer,kasir,pengguna'],
            'is_active' => ['nullable'],
        ]);

        $isSelf = $request->user()->id === $user->id;
        $payload = [
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'role' => $data['role'],
            'is_active' => $isSelf ? true : $request->has('is_active'),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        return back()->with('success', 'Akun diperbarui.');
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri yang sedang aktif.');
        }
        $user->delete();
        return back()->with('success', 'Akun dihapus.');
    }
}