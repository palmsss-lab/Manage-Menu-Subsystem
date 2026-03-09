<?php
// app/Http/Controllers/MenuItemController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    /**
     * Display a listing of menu items.
     */
    public function index(Request $request)
    {
        // Start with query builder
        $query = MenuItem::with('category');
        
        // Search with index-friendly query
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', $searchTerm . '%')
                  ->orWhere('name', 'LIKE', '% ' . $searchTerm . '%');
            });
        }
        
        // Filter by category
        if ($request->filled('category')) {
            $query->where('categories_id', $request->category);
        }
        
        // Use pagination with indexed ordering
        $menuItems = $query->orderBy('id', 'desc')->paginate(10);
        
        // Cache categories
        $categories = Cache::remember('menu_categories', 3600, function () {
            return Category::select('id', 'name')->orderBy('name')->get();
        });
        
        return view('admin.menu-items.index', compact('menuItems', 'categories'));
    }

    /**
     * Show form for creating new menu item.
     */
    public function create()
    {
        $categories = Cache::remember('menu_categories', 3600, function () {
            return Category::select('id', 'name')->orderBy('name')->get();
        });
        
        return view('admin.menu-items.create', compact('categories'));
    }

    /**
     * Store a newly created menu item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'categories_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:menu_items',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // 2MB max
        ]);

        $data = $request->except('image');
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu-items', 'public');
            $data['image_path'] = $path;
        }

        MenuItem::create($data);
        
        // Clear caches
        Cache::forget('menu_items_count');
        Cache::forget('menu_categories');

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    /**
     * Show form for editing menu item.
     */
    public function edit(MenuItem $menuItem)
    {
        $categories = Cache::remember('menu_categories', 3600, function () {
            return Category::select('id', 'name')->orderBy('name')->get();
        });
        
        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    /**
     * Update the specified menu item.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'categories_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:menu_items,name,' . $menuItem->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('image');
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            
            // Store new image
            $path = $request->file('image')->store('menu-items', 'public');
            $data['image_path'] = $path;
        }

        $menuItem->update($data);

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified menu item.
     */
    public function destroy(MenuItem $menuItem)
    {
        // Delete image file if exists
        if ($menuItem->image_path) {
            Storage::disk('public')->delete($menuItem->image_path);
        }
        
        $menuItem->delete();

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}