<?php

namespace App\Http\Controllers;

use App\Jobs\ParseResumeJob;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    public function create()
    {
        return view('resume.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'resume' => [
                'required',
                'file',
                'mimes:pdf,docx',
                'max:' . config('app.resume_max_size', 5120),
            ],
        ]);

        if (! $request->user()->hasCredits()) {
            return back()->withErrors(['credits' => 'You have no review credits remaining.']);
        }

        $file = $request->file('resume');
        $ext  = $file->getClientOriginalExtension();
        $path = $file->store("resumes/{$request->user()->id}", 'local');

        $resume = Resume::create([
            'user_id'           => $request->user()->id,
            'original_filename' => $file->getClientOriginalName(),
            'file_path'         => $path,
            'file_type'         => strtolower($ext),
            'status'            => 'uploaded',
        ]);

        ParseResumeJob::dispatch($resume);

        return redirect()->route('resume.status', $resume);
    }

    public function status(Resume $resume)
    {
        Gate::authorize('view', $resume);
        return view('resume.status', compact('resume'));
    }

    public function statusJson(Resume $resume)
    {
        Gate::authorize('view', $resume);

        $cached = Cache::remember(
            "resume_status_{$resume->id}",
            10,
            fn() => $resume->fresh()->only(['status', 'error_message'])
        );

        return response()->json([
            'status'      => $cached['status'],
            'error'       => $cached['error_message'],
            'redirect_to' => $cached['status'] === 'analyzed'
                ? route('resume.analysis', $resume)
                : null,
        ]);
    }


    public function analysis(Resume $resume)
    {
        // Gate::authorize('view', $resume);

        if (! $resume->isReady()) {
            return redirect()->route('resume.status', $resume);
        }

        // Cache the analysis result for 30 minutes
        $analysis = Cache::remember(
            "analysis_{$resume->id}",
            now()->addMinutes(30),
            fn() => $resume->load('analysis')->analysis
        );

        $jobMatches = $resume->jobMatches()
            ->latest()
            ->take(5)
            ->get();

        return view('resume.analysis', compact('resume', 'analysis', 'jobMatches'));
    }

    public function destroy(Resume $resume)
    {
        Gate::authorize('delete', $resume);
        Storage::disk('local')->delete($resume->file_path);

        // Clear all related caches
        Cache::forget("resume_status_{$resume->id}");
        Cache::forget("analysis_{$resume->id}");

        $resume->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Resume deleted successfully.');
    }

    public function show(Resume $resume)
    {
        Gate::authorize('view', $resume);

        return view('resume.show', compact('resume'));
    }
}
