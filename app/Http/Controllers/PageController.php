<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Paper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $id = $request->input('id');

        return view('page.list', [
            'paper' => Paper::findOrFail($id),
            'pages' => Page::with('category')->where('paper_id', $id)->get()
                ->sortBy('category.order'), //using collection sortBy approach as there will be fixed amount of items
            'categories' => Category::where('status', 1)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attachment_path' => 'required|image',
            'paper_id' => 'required|integer',
            'category_id' => ['required', 'integer', Rule::unique('pages')
                ->where('paper_id', $request->paper_id)
                ->where('category_id', $request->category_id)]
        ]);

        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $validated['attachment_path'] = upload_media($file, config('custom.media_page_path'), now()->format('Y-m'));
            [$width] = getimagesize($file->getRealPath());
            $validated['width'] = $width;
        }

        Page::create($validated);

        return redirect()->route('pages.index', ['id' => $request->input('paper_id')])->with('status', 'page-added');
    }

    public function edit(Page $page): View
    {
        $categories = Category::where('status', 1)->get();

        return view('page.edit', ['page' => $page, 'categories' => $categories]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'attachment_path' => 'nullable|image',
            'paper_id' => 'required|integer',
            'status' => 'required|integer',
            'category_id' => ['required', 'integer', Rule::unique('pages')
                ->where('paper_id', $request->paper_id)
                ->where('category_id', $request->category_id)->ignore($page->id)]
        ]);

        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $validated['attachment_path'] = upload_media($file, config('custom.media_page_path'), now()->format('Y-m'));
            [$width] = getimagesize($file->getRealPath());
            $validated['width'] = $width;
        } else {
            unset($validated['attachment_path']);
        }

        $page->update($validated);

        return redirect()->route('pages.index', ['id' => $page->paper_id])->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('pages.index', ['id' => $page->paper_id])->with('success', 'Page deleted successfully.');
    }

    public function restoreView(Request $request): View
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $pages = Page::onlyTrashed()->where('paper_id', $request->input('id'))->get();

        return view('page.restore', ['pages' => $pages]);
    }

    public function restore($page): RedirectResponse
    {
        $page = Page::withTrashed()->find($page);

        if ($page && $page->trashed()) {
            $page->restore();
            return redirect()->route('pages.restoreView')->with('success', 'Page restored successfully.');
        }

        return redirect()->route('pages.restoreView', ['id' => $page->paper_id])->with('success', 'Page could not restored.');
    }
}
