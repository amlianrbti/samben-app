<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Business;
use App\Models\Category;
use App\Models\WorkHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user'       => $user,
            'businesses' => $user->role === 'pemilik' ? $user->businesses()->with('category')->get() : collect(),
            'categories' => Category::orderBy('nama')->get(),
            'histories'  => $user->role === 'pencari' ? $user->workHistories()->latest()->get() : collect(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // hanya kolom tervalidasi; role dan no_wa tidak bisa diubah dari sini
        $request->user()->update($request->validated());

        return back()->with('status', 'Profil disimpan.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Kata sandi diganti.');
    }

    public function saveBusiness(Request $request, ?int $business = null): RedirectResponse
    {
        $data = $request->validateWithBag('business', [
            'nama_usaha'         => ['required', 'string', 'max:100'],
            'category_id'        => ['required', 'exists:categories,id'],
            'alamat'             => ['required', 'string', 'max:255'],
            'latitude'           => ['required', 'numeric', 'between:-90,90'],
            'longitude'          => ['required', 'numeric', 'between:-180,180'],
            'template_wawancara' => ['nullable', 'string', 'max:500'],
            'template_ditolak'   => ['nullable', 'string', 'max:500'],
            'foto_toko'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $model = $business ? $user->businesses()->findOrFail($business) : new Business(['user_id' => $user->id]);
        unset($data['foto_toko']);
        if ($request->hasFile('foto_toko')) {
            if ($model->foto_toko) {
                Storage::disk('public')->delete($model->foto_toko);
            }
            $model->foto_toko = $request->file('foto_toko')->store('toko', 'public'); // nama acak, bukan nama asli file
        }
        $model->fill($data)->save();

        return back()->with('status', 'Profil usaha disimpan.');
    }

    public function storeHistory(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('history', [
            'posisi'      => ['required', 'string', 'max:100'],
            'nama_tempat' => ['required', 'string', 'max:100'],
            'lama_tahun'  => ['nullable', 'integer', 'between:0,60'],
        ]);

        $request->user()->workHistories()->create($data); // business_id null = pengalaman tulisan sendiri

        return back()->with('status', 'Pengalaman ditambahkan.');
    }

    public function destroyHistory(Request $request, WorkHistory $history): RedirectResponse
    {
        // riwayat dari usaha (business_id terisi) tidak boleh dihapus pencari
        abort_unless($history->user_id === $request->user()->id && $history->business_id === null, 403);
        $history->delete();

        return back()->with('status', 'Pengalaman dihapus.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', ['password' => ['required', 'current_password']]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
