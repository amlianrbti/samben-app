<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\JobPost;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $jobs = JobPost::with('business.category')
            ->where('status', 'aktif')
            ->where('expires_at', '>', now())
            ->whereHas('business')
            ->latest()
            ->get()
            ->map(function (JobPost $p) {
                $b = $p->business;
                $harian = $p->tipe_gaji === 'harian';

                return [
                    'id'      => $p->id,
                    'title'   => $p->judul,
                    'biz'     => $b->nama_usaha,
                    'cat'     => $b->category?->nama ?? 'Lainnya',
                    'lat'     => (float) $b->latitude,
                    'lng'     => (float) $b->longitude,
                    'type'    => $harian ? 'Harian' : 'Bulanan',
                    'sal'     => 'Rp '.number_format($p->besaran_gaji, 0, ',', '.').($harian ? '/hari' : '/bulan'),
                    'exp'     => max(1, (int) ceil(now()->diffInDays($p->expires_at, false))),
                    'addr'    => $b->alamat,
                    'views'   => $p->views,
                    'ago'     => $p->created_at->locale('id')->diffForHumans(),
                    'desc'    => $p->deskripsi,
                    'urgent'  => (bool) $p->is_urgent,
                    'foto'    => $b->foto_toko ? asset('storage/'.$b->foto_toko) : null,
                    // profil lengkap = ada foto toko, alamat, dan titik lokasi
                    'lengkap' => (bool) ($b->foto_toko && $b->alamat && $b->latitude && $b->longitude),
                ];
            })->values();

        $bg = ['bg-samben-orangeBg', 'bg-samben-tealBg', 'bg-samben-tint'];
        $categories = Category::orderBy('nama')->get()->values()->map(fn ($c, $i) => [
            'n'  => $c->nama,
            'd'  => 'Lowongan '.mb_strtolower($c->nama).' terdekat',
            'bg' => $bg[$i % 3],
        ]);

        $faqs = Faq::orderBy('id')->get(['pertanyaan', 'jawaban'])->map(fn ($f) => [$f->pertanyaan, $f->jawaban])->values();

        return view('home', compact('jobs', 'categories', 'faqs'));
    }
}
