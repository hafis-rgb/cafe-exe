<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@cafe.exe',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Manajer Kafe',
            'email' => 'manajer@cafe.exe',
            'password' => Hash::make('manajer123'),
            'role' => 'manajer',
            'is_active' => true,
        ]);

        $kasir = User::create([
            'name' => 'Kasir Satu',
            'email' => 'kasir@cafe.exe',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $pelanggan = User::create([
            'name' => 'Pelanggan Demo',
            'email' => 'pengguna@cafe.exe',
            'password' => Hash::make('pengguna123'),
            'role' => 'pengguna',
            'is_active' => true,
        ]);

        $cats = collect(['Kopi', 'Non-kopi', 'Makanan'])
            ->mapWithKeys(fn ($c) => [$c => Category::create(['name' => $c])->id]);

        $seedMenus = [
            ['Kopi Susu Gula Aren', 'Kopi', 22000, '☕', 'https://images.unsplash.com/photo-1643250096514-736909e95a80?auto=format&fit=crop&w=600&q=70'],
            ['Americano', 'Kopi', 18000, '🫖', 'https://images.unsplash.com/photo-1784044085099-6a0a83af8745?auto=format&fit=crop&w=600&q=70'],
            ['Matcha Latte', 'Non-kopi', 25000, '🧋', 'https://images.unsplash.com/photo-1765162007488-077bb985ae4c?auto=format&fit=crop&w=600&q=70'],
            ['Es Teh Lemon', 'Non-kopi', 15000, '🥤', 'https://images.unsplash.com/photo-1606444006818-3e66c09f2724?auto=format&fit=crop&w=600&q=70'],
            ['Roti Bakar Cokelat', 'Makanan', 18000, '🍞', 'https://images.unsplash.com/photo-1528945522327-7032b0774637?auto=format&fit=crop&w=600&q=70'],
            ['Croissant Mentega', 'Makanan', 20000, '🥐', 'https://images.unsplash.com/photo-1530610476181-d83430b64dcd?auto=format&fit=crop&w=600&q=70'],
        ];

        $menus = collect($seedMenus)->map(fn ($m) => Menu::create([
            'name' => $m[0],
            'category_id' => $cats[$m[1]],
            'price' => $m[2],
            'emoji' => $m[3],
            'image_path' => $m[4],
            'is_available' => true,
        ]));

        $seq = 100;
        for ($d = 6; $d >= 0; $d--) {
            for ($k = 0; $k < 3 + ($d % 3); $k++) {
                $seq++;
                $a = $menus[($k + $d) % 6];
                $b = $menus[($k * 2 + $d + 1) % 6];
                $q = 1 + ($k % 2);
                $status = $d > 0 ? 2 : ($k === 0 ? 2 : ($k === 1 ? 1 : 0));
                $pay = $status === 2 ? 2 : 0;
                $tot = ($a->price * $q) + $b->price;
                $time = now()->subDays($d)->subHours($k * 2);

                $order = Order::create([
                    'order_code' => 'PSN-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    'user_id' => $pelanggan->id,
                    'cashier_id' => $status ? $kasir->id : null,
                    'table_number' => 1 + (($k + $d) % 8),
                    'note' => $k ? null : 'Gula sedikit',
                    'total_amount' => $tot,
                    'status' => $status,
                    'payment_method' => ['tunai', 'qris', 'transfer'][$k % 3],
                    'payment_status' => $pay,
                    'is_archived' => false,
                    'archived_at' => null,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $a->id,
                    'menu_name' => $a->name,
                    'price' => $a->price,
                    'qty' => $q,
                    'subtotal' => $a->price * $q,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $b->id,
                    'menu_name' => $b->name,
                    'price' => $b->price,
                    'qty' => 1,
                    'subtotal' => $b->price,
                ]);
            }
        }
    }
}