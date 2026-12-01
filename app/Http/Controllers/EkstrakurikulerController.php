<?php

namespace App\Http\Controllers;

use App\Support\SchoolData;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EkstrakurikulerController extends Controller
{
    /**
     * Halaman daftar seluruh ekstrakurikuler, dengan filter kategori sederhana.
     */
    public function index(Request $request)
    {
        $semua = collect(SchoolData::ekstrakurikuler());

        $kategori = $request->query('kategori');

        $ekstrakurikuler = $kategori
            ? $semua->where('kategori', $kategori)->values()
            : $semua;

        $kategoriList = $semua->pluck('kategori')->unique()->values();

        return view('ekstrakurikuler.index', [
            'ekstrakurikuler' => $ekstrakurikuler,
            'kategoriList' => $kategoriList,
            'kategoriAktif' => $kategori,
        ]);
    }

    /**
     * Halaman detail satu ekstrakurikuler.
     */
    public function show(string $slug)
    {
        $item = collect(SchoolData::ekstrakurikuler())->firstWhere('slug', $slug);

        if (! $item) {
            throw new NotFoundHttpException('Ekstrakurikuler tidak ditemukan.');
        }

        $lainnya = collect(SchoolData::ekstrakurikuler())
            ->where('slug', '!=', $slug)
            ->take(3);

        return view('ekstrakurikuler.show', [
            'item' => $item,
            'lainnya' => $lainnya,
        ]);
    }
}
