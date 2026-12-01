<?php

namespace App\Http\Controllers;

use App\Support\SchoolData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
class KontakController extends Controller
{
    public function index()
    {
        return view('kontak', [
            'profil' => SchoolData::profil(),
        ]);
    }

    /**
     * Proses pengiriman form kontak.
     * Saat ini hanya validasi + pesan sukses (silakan sambungkan ke
     * Mail::send(), model Pesan, atau notifikasi lain sesuai kebutuhan).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'min:10'],
        ]);

        // TODO: kirim email / simpan ke database sesuai kebutuhan.
        // Mail::to('info@sman1harapanbangsa.sch.id')->send(new PesanKontak($validated));

        return back()->with('status', 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda kembali.');
    }
}
