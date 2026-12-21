<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidangUtama = Bidang::where('tipe', 'utama')->latest()->get();
        $bidangTurunan = Bidang::where('tipe', 'turunan')->latest()->get();
        return view('superadmin.bidang.index', compact('bidangUtama', 'bidangTurunan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'tipe' => 'required|in:utama,turunan',
        ]);

        Bidang::create($request->only('nama_bidang', 'tipe'));

        return back()->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function destroy(Bidang $bidang)
    {
        $bidang->delete();
        return back()->with('success', 'Bidang berhasil dihapus.');
    }
}
