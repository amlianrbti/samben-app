<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    private function isOpen(JobPost $job): bool
    {
        return $job->status === 'aktif' && $job->expires_at && $job->expires_at->isFuture();
    }

    public function show(Request $request, JobPost $job): View
    {
        $job->load('business.category');
        $user = $request->user();

        if (! $user) {
            // setelah login, pelamar kembali ke lowongan ini
            session(['url.intended' => route('jobs.show', $job)]);
        }
        if (! session()->has("viewed.{$job->id}")) {
            $job->increment('views');
            session(["viewed.{$job->id}" => true]);
        }

        return view('jobs.show', [
            'job'     => $job,
            'open'    => $this->isOpen($job),
            'applied' => $user && $user->role === 'pencari'
                ? Application::where('job_post_id', $job->id)->where('user_id', $user->id)->exists() : false,
            'total'   => Application::where('job_post_id', $job->id)->count(),
            'reported' => $user && $user->role === 'pencari'
                ? Report::where('job_post_id', $job->id)->where('user_id', $user->id)->exists() : false,
        ]);
    }

    public function apply(Request $request, JobPost $job): RedirectResponse
    {
        abort_unless($this->isOpen($job), 404);

        $userId = $request->user()->id;
        if (! Application::where('job_post_id', $job->id)->where('user_id', $userId)->exists()) {
            $app = new Application();
            $app->forceFill(['job_post_id' => $job->id, 'user_id' => $userId, 'status' => 'baru'])->save();
        }

        return redirect()->route('jobs.show', $job)->with('status', 'Lamaran terkirim. Pemilik usaha akan menghubungi lewat WhatsApp.');
    }

    public function report(Request $request, JobPost $job): RedirectResponse
    {
        $data = $request->validate([
            'alasan'  => ['required', 'in:Lowongan palsu atau penipuan,Diminta membayar biaya,Gaji tidak sesuai,Informasi tidak jelas,Lainnya'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ]);

        $userId = $request->user()->id;
        if (! Report::where('job_post_id', $job->id)->where('user_id', $userId)->exists()) {
            $r = new Report();
            $r->forceFill([
                'job_post_id' => $job->id,
                'user_id'     => $userId,
                'alasan'      => $data['alasan'].(! empty($data['catatan']) ? ': '.$data['catatan'] : ''),
            ])->save();
        }

        return redirect()->route('jobs.show', $job)->with('status', 'Terima kasih. Laporanmu dicatat dan akan ditinjau tim SAMBEN.');
    }

    public function mine(Request $request): View
    {
        $apps = Application::where('user_id', $request->user()->id)->latest()->get();
        $jobs = JobPost::with('business')->whereIn('id', $apps->pluck('job_post_id'))->get()->keyBy('id');

        return view('pencari.applications', compact('apps', 'jobs'));
    }
}
