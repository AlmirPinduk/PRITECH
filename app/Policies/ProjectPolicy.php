<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Anyone authenticated can view projects.
     */
    public function view(User $user, Project $project): bool
    {
        return true;
    }

    /**
     * Only the project owner can update it.
     */
    public function update(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $project->owner_id;
    }

    /**
     * Only the project owner can delete it.
     */
    public function delete(User $user, Project $project): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $project->owner_id;
    }
}
