<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // A couple of named users for demoing the "project owner" authorization bonus.
        $owner1 = User::factory()->create([
            'name' => 'Alice Owner',
            'email' => 'alice@example.com',
            'role' => 'owner',
        ]);

        $owner2 = User::factory()->create([
            'name' => 'Bob Owner',
            'email' => 'bob@example.com',
            'role' => 'owner',
        ]);

        $members = User::factory(5)->create();

        // A fixed set of tags so they're easy to filter by in the demo.
        $tags = collect(['bug', 'feature', 'urgent', 'backend', 'frontend', 'design'])
            ->map(fn ($name) => Tag::factory()->create(['name' => $name]));

        Project::factory(2)->create(['owner_id' => $owner1->id])
            ->each(function (Project $project) use ($tags, $members) {
                $this->seedIssuesForProject($project, $tags, $members);
            });

        Project::factory(2)->create(['owner_id' => $owner2->id])
            ->each(function (Project $project) use ($tags, $members) {
                $this->seedIssuesForProject($project, $tags, $members);
            });
    }

    private function seedIssuesForProject(Project $project, $tags, $members): void
    {
        Issue::factory(6)
            ->create(['project_id' => $project->id])
            ->each(function (Issue $issue) use ($tags, $members) {
                $issue->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')->toArray()
                );

                $issue->members()->attach(
                    $members->random(rand(0, 2))->pluck('id')->toArray()
                );

                Comment::factory(rand(0, 4))->create(['issue_id' => $issue->id]);
            });
    }
}
