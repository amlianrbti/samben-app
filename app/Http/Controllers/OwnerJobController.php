<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerJobController extends Controller
{
    private function needBusiness(): RedirectResponse
    {
        return redirect()->route('profile.edit')->with('status', 'Lengkapi profil usaha dulu sebelum memasang lowongan.');
    }

    public function index(Request $request): View|RedirectResponse
    {
        $ids = $request->user()->businesses()->pluck('id');
        if ($ids->isEmpty()) {
            return $this->needBusiness();
        }

        $posts = JobPost::with('business')->whereIn('business_id', $ids)->latest()->get();
        $applicants = Application::selectRaw('job_post_id, count(*) as total')
            ->whereIn('job_post_id', $posts->pluck('id'))->groupBy('job_post_id')->pluck('total', 'job_post_id');

        return view('pemilik.dashboard', compact('posts', 'applicants'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $businesses = $request->user()->businesses()->get();

        return $businesses->isEmpty() ? $this->needBusiness() : view('pemilik.job-create', compact('businesses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $ownIds = $request->user()->businesses()->pluck('id')->all();

        $data = $request->validate([
            'business_id'  => ['required', 'integer', 'in:'.implode(',', $ownIds ?: [0])],
            'judul'        => ['required', 'string', 'max:100'],
            'deskripsi'    => ['required', 'string', 'max:1000'],
            'tipe_gaji'    => ['required', 'in:harian,bulanan'],
            'besaran_gaji' => ['required', 'integer', 'min:10000', 'max:100000000'],
            'masa_tayang'  => ['required', 'in:3,7,14,30'],
            'is_urgent'    => ['nullable', 'boolean'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $post = new JobPost();
        $post->forceFill([
            'business_id'  => $data['business_id'],
            'judul'        => $data['judul'],
            'deskripsi'    => $data['deskripsi'],
            'tipe_gaji'    => $data['tipe_gaji'],
            'besaran_gaji' => $data['besaran_gaji'],
            'is_urgent'    => $request->boolean('is_urgent'),
            'status'       => 'aktif',
            'views'        => 0,
            'expires_at'   => now()->addDays((int) $data['masa_tayang']),
            'foto'         => $request->hasFile('foto') ? $request->file('foto')->store('lowongan', 'public') : null,
        ])->save();

        return redirect()->route('pemilik.dashboard')->with('status', 'Lowongan dipasang dan langsung tampil di beranda.');
    }

    public function extend(Request $request, JobPost $job): RedirectResponse
    {
        abort_unless($job->business && $job->business->user_id === $request->user()->id, 403);
        abort_if($job->status === 'terisi', 404);

        $days = (int) $request->validate(['masa_tayang' => ['required', 'in:3,7,14,30']])['masa_tayang'];
        $base = $job->expires_at && $job->expires_at->isFuture() ? $job->expires_at->copy() : now();
        $job->forceFill(['expires_at' => $base->addDays($days), 'status' => 'aktif'])->save();

        return back()->with('status', "Lowongan diperpanjang {$days} hari.");
    }

    public function markFilled(Request $request, JobPost $job): RedirectResponse
    {
        abort_unless($job->business && $job->business->user_id === $request->user()->id, 403);
        $job->forceFill(['status' => 'terisi'])->save();

        return back()->with('status', 'Lowongan ditandai terisi dan turun dari beranda.');
    }
}
