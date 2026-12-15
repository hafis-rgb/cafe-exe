<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function beranda()
    {
        $menuCount = Menu::count();
        return view('cafe.beranda', compact('menuCount'));
    }

    public function menu(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cat = (string) $request->query('cat', 'Semua');
        $sort = (string) $request->query('sort', 'd');

        $categories = Category::orderBy('id')->get();

        $query = Menu::with('category');
        if ($cat !== '' && $cat !== 'Semua') {
            $query->whereHas('category', fn ($builder) => $builder->where('name', $cat));
        }
        if ($q !== '') {
            $query->where('name', 'like', '%' . $q . '%');
        }

        match ($sort) {
            'lo' => $query->orderBy('price', 'asc'),
            'hi' => $query->orderBy('price', 'desc'),
            'az' => $query->orderBy('name', 'asc'),
            default => $query->orderBy('id', 'asc'),
        };

        $menus = $query->get();
        $cart = session('cart', []);

        return view('cafe.menu', compact('menus', 'categories', 'q', 'cat', 'sort', 'cart'));
    }
}