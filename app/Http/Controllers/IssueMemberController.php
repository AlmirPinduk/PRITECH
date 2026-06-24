<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class IssueMemberController extends Controller
{
    /**
     * Assign a member (user) to an issue via AJAX. Bonus feature.
     */
    public function store(Issue $issue, User $user): JsonResponse
    {
        $issue->members()->syncWithoutDetaching([$user->id]);

        return response()->json([
            'members' => $issue->members()->get(),
        ]);
    }

    /**
     * Remove a member from an issue via AJAX.
     */
    public function destroy(Issue $issue, User $user): JsonResponse
    {
        $issue->members()->detach($user->id);

        return response()->json([
            'members' => $issue->members()->get(),
        ]);
    }
}
