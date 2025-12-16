<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryItem;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $search = $request->get('search');
        $query = InventoryItem::query();
        if ($category) {
            $query->where('category', $category);
        }
        if ($search) {
            $query->where('name', 'like', "%$search%");
        }
        $items = $query->get();
        $categories = ['perkakas', 'bahan baku', 'device', 'device rusak'];
        return view('inventory.index', compact('items', 'categories', 'category', 'search'));
    }
}
