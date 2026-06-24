<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('issues')->orderBy('name')->paginate(20);

        return view('tags.index', compact('tags'));
    }

    /**
     * Create a new tag. Supports both a normal page submit and an AJAX request
     * (used from the "attach tag" modal on the issue detail page).
     */
    public function store(StoreTagRequest $request): JsonResponse|RedirectResponse
    {
        $tag = Tag::create($request->validated());

        if ($request->wantsJson()) {
            return response()->json(['tag' => $tag], 201);
        }

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag created successfully.');
    }
}
