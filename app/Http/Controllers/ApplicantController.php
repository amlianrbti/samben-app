<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use App\Models\WorkHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    /** Pastikan lowongan milik pemilik yang login. */
    private function ownJob(Request $request, int $jobId): JobPost
    {
        $job = JobPost::with('business')->findOrFail($jobId);
        abort_unless($job->business && $job->business->user_id === $request->user()->id, 403);

        return $job;
    }

    /** Pesan WhatsApp: sapaan + nama + posisi + toko otomatis, lanjutannya dari template pemilik. */
    private function message(Application $app, JobPost $job, User $pelamar): string
    {
        $b = $job->business;
        $head = "Halo {$pelamar->nama}, terima kasih sudah melamar posisi {$job->judul} di {$b->nama_usaha}. ";

        return match ($app->status) {
            'wawancara' => $head.'Kami mengundang Anda wawancara pada '
                .Carbon::parse($app->tanggal_wawancara)->locale('id')->translatedFormat('l, d F Y')
                .' pukul '.Carbon::parse($app->tanggal_wawancara)->format('H.i').'. '
                .($b->template_wawancara ?: 'Mohon konfirmasi kehadiran Anda.'),
            'ditolak'   => $head.($b->template_ditolak ?: 'Mohon maaf, saat ini kami belum bisa melanjutkan lamaran Anda. Semoga sukses di kesempatan lain.'),
            'diterima'  => "Selamat {$pelamar->nama}! Anda diterima sebagai {$job->judul} di {$b->nama_usaha}. Kami akan menghubungi Anda untuk jadwal mulai kerja.",
            default     => '',
        };
    }

    public function index(Request $request, int $job): View
    {
        $post = $this->ownJob($request, $job);
        $apps = Application::where('job_post_id', $post->id)->latest()->get();
        $users = User::whereIn('id', $apps->pluck('user_id'))->get()->keyBy('id');
        $history = WorkHistory::whereIn('user_id', $apps->pluck('user_id'))->get()->groupBy('user_id');
        $messages = $apps->mapWithKeys(fn ($a) => [
            $a->id => isset($users[$a->user_id]) && $a->status !== 'baru' ? $this->message($a, $post, $users[$a->user_id]) : '',
        ]);

        return view('pemilik.applicants', ['job' => $post, 'apps' => $apps, 'users' => $users, 'history' => $history, 'messages' => $messages]);
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $job = $this->ownJob($request, $application->job_post_id);

        $data = $request->validate([
            'status'            => ['required', 'in:wawancara,ditolak,diterima'],
            'tanggal_wawancara' => ['required_if:status,wawancara', 'nullable', 'date', 'after:now'],
        ], [
            'tanggal_wawancara.required_if' => 'Isi tanggal dan jam wawancara.',
            'tanggal_wawancara.after'       => 'Tanggal wawancara harus di masa depan.',
        ]);

        $application->forceFill([
            'status'            => $data['status'],
            'tanggal_wawancara' => $data['status'] === 'wawancara' ? Carbon::parse($data['tanggal_wawancara'])->format('Y-m-d H:i:s') : null,
        ])->save();

        // 2.15: pelamar diterima otomatis tercatat di riwayat kerjanya
        if ($data['status'] === 'diterima') {
            $exists = WorkHistory::where('user_id', $application->user_id)
                ->where('business_id', $job->business_id)->where('posisi', $job->judul)->exists();
            if (! $exists) {
                $h = new WorkHistory();
                $h->forceFill([
                    'user_id'     => $application->user_id,
                    'business_id' => $job->business_id,
                    'posisi'      => $job->judul,
                    'nama_tempat' => $job->business->nama_usaha,
                    'lama_tahun'  => 0,
                ])->save();
            }
        }

        return back()->with('status', 'Status pelamar disimpan. Tombol WhatsApp sudah aktif.');
    }

    /** Nomor pelamar tidak pernah tampil di halaman; baru dipakai saat server mengalihkan ke WhatsApp. */
    public function whatsapp(Request $request, Application $application): RedirectResponse
    {
        $job = $this->ownJob($request, $application->job_post_id);
        abort_if($application->status === 'baru', 404);

        $pelamar = User::findOrFail($application->user_id);
        $text = rawurlencode($this->message($application, $job, $pelamar));

        return redirect()->away('https://wa.me/'.$pelamar->no_wa.'?text='.$text);
    }
}
