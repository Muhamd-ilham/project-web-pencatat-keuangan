<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:20',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['color'] = $validated['color'] ?? ($validated['type'] === 'income' ? '#10b981' : '#f43f5e');

        $category = Category::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'category' => $category,
            ]);
        }

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        abort_if($category->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:20',
        ]);

        $category->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'category' => $category,
            ]);
        }

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_if($category->user_id !== auth()->id(), 403);
        $id = $category->id;
        $category->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'id' => $id,
            ]);
        }

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
