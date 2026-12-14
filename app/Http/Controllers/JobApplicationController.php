<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = in_array($status, JobApplication::STATUSES, true) ? $status : null;

        $applications = JobApplication::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('applied_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('applications.index', [
            'applications' => $applications,
            'status' => $status,
        ]);
    }

    public function show(JobApplication $application): View
    {
        return view('applications.show', ['app' => $application]);
    }

    public function create(): View
    {
        return view('applications.create', ['app' => new JobApplication]);
    }

    public function store(JobApplicationRequest $request): RedirectResponse
    {
        JobApplication::create($request->validated());

        return redirect()->route('applications.index')->with('success', 'Application added!');
    }

    public function edit(JobApplication $application): View
    {
        return view('applications.edit', ['app' => $application]);
    }

    public function update(JobApplicationRequest $request, JobApplication $application): RedirectResponse
    {
        $application->update($request->validated());

        return redirect()->route('applications.show', $application)->with('success', 'Application updated!');
    }

    public function destroy(JobApplication $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('applications.index')->with('success', 'Application deleted.');
    }
}
