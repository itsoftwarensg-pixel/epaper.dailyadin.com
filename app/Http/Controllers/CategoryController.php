<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('category.list', [
            'categories' => Category::orderBy('order', 'asc')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Category::class);

        return view('category.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);

        $validated = $request->validated();
        if (empty($validated['alias'])) $validated['alias'] = Str::slug($validated['name']);
        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('update', $category);

        return view('category.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $validated = $request->validated();

        if (empty($validated['alias'])) $validated['alias'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    public function updateOrders(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'orders' => 'required|array',
            'orders.*' => 'exists:categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orders = $request->input('orders');

        foreach ($orders as $index => $id) {
            Category::where('id', $id)->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Orders updated successfully']);
    }

    public function restoreView(): View
    {
        Gate::authorize('restore', Category::class);

        $categories = Category::onlyTrashed()->get();

        return view('category.restore', ['categories' => $categories]);
    }

    public function restore($category): RedirectResponse
    {
        Gate::authorize('restore', Category::class);

        $category = Category::withTrashed()->find($category);

        if ($category && $category->trashed()) {
            $category->restore();
            return redirect()->route('categories.restoreView')->with('success', 'Category restored successfully.');
        }

        return redirect()->route('categories.restoreView')->with('success', 'Category could not restored.');
    }
}
