<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ETiket;
use App\Services\ETiketQrCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // Menampilkan halaman utama profil
    public function index(Request $request): View
    {
        $user = $this->currentUser($request);

        $eTikets = ETiket::query()
            ->with(['detailPesanan.tiket'])
            ->whereHas('detailPesanan.pesanan', function ($query) use ($user) {
                $query->where('user_id', $user->user_id)
                    ->whereHas('pembayaran', function ($query) {
                        $query->where(
                            'status_pembayaran',
                            'pembayaran_berhasil'
                        );
                    });
            })
            ->orderByDesc('eticket_id')
            ->get();

        $qrCode = new ETiketQrCode();

        foreach ($eTikets as $eTiket) {
            $eTiket->qr_svg = $qrCode->render(
                $eTiket->qr_code_token
            );
        }

        return view('profile.index', [
            'user' => $user,
            'eTikets' => $eTikets,
        ]);
    }

    // Menampilkan halaman edit profil
    public function edit(Request $request): View
    {
        $user = $this->currentUser($request);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    // Menyimpan perubahan profil
    public function update(Request $request): RedirectResponse
    {
        $user = $this->currentUser($request);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.public')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    private function currentUser(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(403);
        }

        return $user;
    }
}