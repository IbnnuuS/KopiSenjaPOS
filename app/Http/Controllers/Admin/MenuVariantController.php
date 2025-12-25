<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuVariant;
use Illuminate\Http\Request;

class MenuVariantController extends Controller
{
    public function index(Menu $menu)
    {
        $variants = $menu->variants()->latest()->get();
        return view('admin.variants.index', compact('menu', 'variants'));
    }

    public function create(Menu $menu)
    {
        return view('admin.variants.create', compact('menu'));
    }

    public function store(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_delta' => 'required|numeric',
        ]);

        $menu->variants()->create([
            'name' => $request->name,
            'price_delta' => $request->price_delta,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.menus.variants.index', $menu->id)->with('success', 'Variant added successfully.');
    }

    public function edit(MenuVariant $variant)
    {
        $menu = $variant->menu;
        return view('admin.variants.edit', compact('variant', 'menu'));
    }

    public function update(Request $request, MenuVariant $variant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_delta' => 'required|numeric',
        ]);

        $variant->update([
            'name' => $request->name,
            'price_delta' => $request->price_delta,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.menus.variants.index', $variant->menu_id)->with('success', 'Variant updated successfully.');
    }

    public function destroy(MenuVariant $variant)
    {
        $menuId = $variant->menu_id;
        $variant->delete();
        return redirect()->route('admin.menus.variants.index', $menuId)->with('success', 'Variant deleted successfully.');
    }
}
