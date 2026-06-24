<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;

class IssueTagController extends Controller
{
    /**
     * Attach a tag to an issue via AJAX (no full page reload).
     */
    public function store(Issue $issue, Tag $tag): JsonResponse
    {
        $issue->tags()->syncWithoutDetaching([$tag->id]);

        return response()->json([
            'tags' => $issue->tags()->get(),
        ]);
    }

    /**
     * Detach a tag from an issue via AJAX.
     */
    public function destroy(Issue $issue, Tag $tag): JsonResponse
    {
        $issue->tags()->detach($tag->id);

        return response()->json([
            'tags' => $issue->tags()->get(),
        ]);
    }
}
