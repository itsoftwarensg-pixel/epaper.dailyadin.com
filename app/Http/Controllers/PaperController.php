<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Paper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaperController extends Controller
{
    public function index(): View
    {
        return view('paper.list', [
            'papers' => Paper::orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(20),
        ]);
    }

    public function create(): View
    {
        $editions = Edition::where('status', 1)->get();
        return view('paper.create', ['editions' => $editions]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:tomorrow',
            'edition_id' => ['required', 'integer', Rule::unique('papers')
                ->where('date', $request->date)
                ->where('edition_id', $request->edition_id)]
        ]);

        Paper::create($validated);

        return redirect()->route('papers.index')->with('success', 'Paper created successfully.');
    }

    public function edit(Paper $paper): View
    {
        $editions = Edition::where('status', 1)->get();

        return view('paper.edit', ['paper' => $paper, 'editions' => $editions]);
    }

    public function update(Request $request, Paper $paper): RedirectResponse
    {
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:tomorrow',
            'edition_id' => ['required', 'integer', Rule::unique('papers')
                ->where('date', $request->date)
                ->where('edition_id', $request->edition_id)->ignore($paper->id)],
            'is_published' => 'required|integer'
        ]);

        $paper->update($validated);

        Cache::forget(config('custom.cache_keys.paper') . '-' . now()->format('Y-m-d'));

        return redirect()->route('papers.index')->with('success', 'Paper updated successfully.');
    }

    public function destroy(Paper $paper): RedirectResponse
    {
        Gate::authorize('delete', $paper);

        /*TODO:
         * can work with checking published article
         * */

        $paper->delete();

        return redirect()->route('papers.index')->with('success', 'Paper deleted successfully.');
    }

    public function restoreView(): View
    {
        Gate::authorize('restore', Paper::class);

        $papers = Paper::onlyTrashed()->get();

        return view('paper.restore', ['papers' => $papers]);
    }

    public function restore($paper): RedirectResponse
    {
        Gate::authorize('restore', Paper::class);

        $paper = Paper::withTrashed()->find($paper);

        if ($paper && $paper->trashed()) {
            $paper->restore();
            return redirect()->route('papers.restoreView')->with('success', 'Paper restored successfully.');
        }

        return redirect()->route('papers.restoreView')->with('success', 'Paper could not restored.');
    }

    public function clearCache(): RedirectResponse
    {
        Cache::forget(config('custom.cache_keys.paper') . '-' . now()->format('Y-m-d'));

        return redirect()->route('papers.index')->with('success', 'Active paper cache cleared successfully.');
    }
}
