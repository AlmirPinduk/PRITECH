<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        // Eager load project + tags + comments count to avoid N+1 in the list.
        $issues = Issue::query()
            ->with(['project', 'tags'])
            ->withCount('comments')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))
            ->when($request->filled('tag'), function ($q) use ($request) {
                $q->whereHas('tags', fn ($tagQuery) => $tagQuery->where('tags.id', $request->integer('tag')));
            })
            ->when($request->filled('q'), function ($q) use ($request) {
                $search = $request->string('q');
                $q->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $tags = Tag::orderBy('name')->get();

        return view('issues.index', compact('issues', 'tags'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $selectedProjectId = $request->integer('project_id') ?: null;

        return view('issues.create', compact('projects', 'tags', 'selectedProjectId'));
    }

    public function store(StoreIssueRequest $request): RedirectResponse
    {
        $issue = Issue::create($request->safe()->except('tags'));

        if ($request->filled('tags')) {
            $issue->tags()->sync($request->input('tags'));
        }

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue created successfully.');
    }

    public function show(Issue $issue): View
    {
        // Eager load everything needed for the detail page; comments are paginated via AJAX separately.
        $issue->load(['project', 'tags', 'members']);

        $allTags = Tag::orderBy('name')->get();

        return view('issues.show', compact('issue', 'allTags'));
    }

    public function edit(Issue $issue): View
    {
        $issue->load('tags');
        $projects = Project::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('issues.edit', compact('issue', 'projects', 'tags'));
    }

    public function update(UpdateIssueRequest $request, Issue $issue): RedirectResponse
    {
        $issue->update($request->validated());

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Issue updated successfully.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $projectId = $issue->project_id;
        $issue->delete();

        return redirect()
            ->route('projects.show', $projectId)
            ->with('success', 'Issue deleted successfully.');
    }
}
