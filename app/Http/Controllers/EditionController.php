<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditionRequest;
use App\Models\Edition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EditionController extends Controller
{
    public function index(): View
    {
        return view('edition.list', [
            'editions' => Edition::get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Edition::class);

        return view('edition.create');
    }

    public function store(EditionRequest $request): RedirectResponse
    {
        Gate::authorize('create', Edition::class);

        $validated = $request->validated();
        if (empty($validated['alias'])) $validated['alias'] = Str::slug($validated['name']);
        Edition::create($validated);

        Cache::forget(config('custom.cache_keys.edition'));

        return redirect()->route('editions.index')->with('success', 'Edition created successfully.');
    }

    public function edit(Edition $edition): View
    {
        Gate::authorize('update', $edition);

        return view('edition.edit', ['edition' => $edition]);
    }

    public function update(EditionRequest $request, Edition $edition): RedirectResponse
    {
        Gate::authorize('update', $edition);

        $validated = $request->validated();

        if (empty($validated['alias'])) $validated['alias'] = Str::slug($validated['name']);

        $edition->update($validated);

        Cache::forget(config('custom.cache_keys.edition'));

        return redirect()->route('editions.index')->with('success', 'Edition updated successfully.');
    }

    public function destroy(Edition $edition): RedirectResponse
    {
        Gate::authorize('delete', $edition);

        $edition->delete();

        Cache::forget(config('custom.cache_keys.edition'));

        return redirect()->route('editions.index')->with('success', 'Edition deleted successfully.');
    }

    public function restoreView(): View
    {
        Gate::authorize('restore', Edition::class);

        $editions = Edition::onlyTrashed()->get();

        return view('edition.restore', ['editions' => $editions]);
    }

    public function restore($edition): RedirectResponse
    {
        Gate::authorize('restore', Edition::class);

        $edition = Edition::withTrashed()->find($edition);

        if ($edition && $edition->trashed()) {
            $edition->restore();

            Cache::forget(config('custom.cache_keys.edition'));

            return redirect()->route('editions.restoreView')->with('success', 'Edition restored successfully.');
        }

        return redirect()->route('editions.restoreView')->with('success', 'Edition could not restored.');
    }
}
