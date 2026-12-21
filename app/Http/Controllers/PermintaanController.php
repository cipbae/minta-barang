<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermintaanController extends Controller
{
    // Halaman Admin Bidang: Form + Daftar Permintaan Bidang Tersebut
    public function index()
    {
        $user = Auth::user();
        $permintaans = Permintaan::with(['bidangTujuan'])
            ->where('bidang_asal_id', $user->bidang_id)
            ->latest()
            ->get();

        $bidangUtama = Bidang::where('tipe', 'utama')->get();

        // Generate Nomor Otomatis (Contoh: REQ-20261214-002)
        $countToday = Permintaan::whereDate('created_at', today())->count() + 1;
        $autoNomor = 'REQ-' . date('Ymd') . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        return view('bidang.permintaan.index', compact('permintaans', 'bidangUtama', 'autoNomor'));
    }

    // Simpan Permintaan Baru dari Admin Bidang
    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required|string|unique:permintaans,nomor',
            'bidang_tujuan_id' => 'required|exists:bidangs,id',
            'uraian' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        Permintaan::create([
            'nomor' => $request->nomor,
            'bidang_asal_id' => Auth::user()->bidang_id,
            'bidang_tujuan_id' => $request->bidang_tujuan_id,
            'user_id' => Auth::id(),
            'uraian' => $request->uraian,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan barang berhasil diajukan.');
    }

    // Halaman Edit Permintaan (Admin Bidang)
    public function edit(Permintaan $permintaan)
    {
        $user = Auth::user();

        if ($permintaan->bidang_asal_id !== $user->bidang_id) {
            abort(403);
        }

        if ($permintaan->status !== 'pending') {
            return redirect()->route('permintaan.index')
                ->with('error', 'Permintaan yang sudah diproses tidak dapat diedit.');
        }

        $bidangUtama = Bidang::where('tipe', 'utama')->get();

        return view('bidang.permintaan.edit', compact('permintaan', 'bidangUtama'));
    }

    // Simpan Perubahan Permintaan
    public function update(Request $request, Permintaan $permintaan)
    {
        $user = Auth::user();

        if ($permintaan->bidang_asal_id !== $user->bidang_id) {
            abort(403);
        }

        if ($permintaan->status !== 'pending') {
            return redirect()->route('permintaan.index')
                ->with('error', 'Permintaan yang sudah diproses tidak dapat diubah.');
        }

        $request->validate([
            'nomor' => 'required|string|unique:permintaans,nomor,' . $permintaan->id,
            'bidang_tujuan_id' => 'required|exists:bidangs,id',
            'uraian' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $permintaan->update([
            'nomor' => $request->nomor,
            'bidang_tujuan_id' => $request->bidang_tujuan_id,
            'uraian' => $request->uraian,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('permintaan.index')
            ->with('success', 'Permintaan barang berhasil diperbarui.');
    }

    // Hapus Permintaan
    public function destroy(Permintaan $permintaan)
    {
        $user = Auth::user();

        if ($permintaan->bidang_asal_id !== $user->bidang_id) {
            abort(403);
        }

        if ($permintaan->status !== 'pending') {
            return back()->with('error', 'Permintaan yang sudah disetujui/ditolak tidak dapat dihapus.');
        }

        $permintaan->delete();

        return back()->with('success', 'Permintaan barang berhasil dihapus.');
    }

    // Halaman Superadmin: Verifikasi Permintaan (Pending)
    public function verifikasiIndex()
    {
        $permintaans = Permintaan::with(['bidangAsal', 'bidangTujuan', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('superadmin.verifikasi.index', compact('permintaans'));
    }

    // Proses Setujui / Tolak oleh Superadmin
    public function updateStatus(Request $request, Permintaan $permintaan)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $permintaan->update(['status' => $request->status]);

        return back()->with('success', 'Status permintaan berhasil diperbarui menjadi ' . strtoupper($request->status));
    }

    // Halaman Superadmin: Daftar Laporan yang Telah Disetujui
    public function laporanDisetujui()
    {
        $laporans = Permintaan::with(['bidangAsal', 'bidangTujuan', 'user'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        return view('superadmin.laporan.index', compact('laporans'));
    }
}
