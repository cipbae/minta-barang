<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-amber-600">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    <span>Sistem Permintaan Barang • Minta-Barang</span>
                </div>
                <h2 class="mt-1 font-bold text-xl text-slate-900 leading-tight">
                    Permintaan Barang — {{ auth()->user()->bidang->nama_bidang }}
                </h2>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="inline-flex items-center rounded-full bg-blue-950/5 border border-blue-900/15 px-3 py-1 text-xs font-medium text-blue-950">
                    Total: {{ $permintaans->count() }} Item
                </span>
                <span class="inline-flex items-center rounded-full bg-amber-500/15 border border-amber-500/30 px-3 py-1 text-xs font-semibold text-amber-800">
                    Menunggu: {{ $permintaans->where('status', 'pending')->count() }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10 bg-slate-100/80 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Aksen Garis Atas Khas PU -->
            <div class="h-1.5 w-full rounded-full bg-gradient-to-r from-blue-950 via-blue-800 to-amber-500 shadow-xs"></div>

            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50/90 px-4 py-3.5 text-emerald-900 shadow-xs">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            <!-- Notifikasi Error -->
            @if(session('error'))
                <div class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-rose-900 shadow-xs">
                    <svg class="h-5 w-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            <!-- Error Validasi Form -->
            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-rose-900 shadow-xs">
                    <div class="text-sm font-semibold mb-1">Periksa kembali isian formulir:</div>
                    <ul class="list-disc list-inside text-sm space-y-0.5 text-rose-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Form Pengajuan Permintaan Barang -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-blue-950 to-blue-900 px-6 py-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-base sm:text-lg font-semibold text-white tracking-tight">
                            Form Pengajuan Permintaan Barang
                        </h3>
                        <p class="text-xs text-blue-200 mt-0.5">
                            Ajukan kebutuhan barang operasional dari bidang Anda kepada Bidang Utama
                        </p>
                    </div>
                    <span class="hidden sm:inline-flex items-center rounded-md bg-amber-400/20 border border-amber-300/30 px-2.5 py-1 text-xs font-medium text-amber-200">
                        Input Baru
                    </span>
                </div>

                <form action="{{ route('permintaan.store') }}" method="POST" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="nomor" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                ID / Nomor Permintaan
                            </label>
                            <input type="text" id="nomor" name="nomor" value="{{ old('nomor', $autoNomor) }}" required
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 font-medium shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                        </div>

                        <div>
                            <label for="bidang_tujuan_id" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                Tujuan (Bidang Utama)
                            </label>
                            <select id="bidang_tujuan_id" name="bidang_tujuan_id" required
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                                @foreach($bidangUtama as $bu)
                                    <option value="{{ $bu->id }}" {{ old('bidang_tujuan_id') == $bu->id ? 'selected' : '' }}>
                                        {{ $bu->nama_bidang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="uraian" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                Uraian Barang
                            </label>
                            <input type="text" id="uraian" name="uraian" value="{{ old('uraian') }}" placeholder="Contoh: Kertas A4 80gr" required
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 placeholder:text-slate-400 shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                        </div>

                        <div>
                            <label for="jumlah" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                Jumlah
                            </label>
                            <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                        </div>

                        <div>
                            <label for="satuan" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                Satuan
                            </label>
                            <input type="text" id="satuan" name="satuan" value="{{ old('satuan') }}" placeholder="Rim / Box / Unit" required
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 placeholder:text-slate-400 shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                        </div>

                        <div>
                            <label for="keterangan" class="block text-xs font-semibold uppercase tracking-wide text-slate-700 mb-1.5">
                                Keterangan
                            </label>
                            <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" placeholder="Opsional (keperluan kegiatan / catatan)"
                                class="block w-full rounded-xl border-slate-300 bg-slate-50/60 text-slate-900 placeholder:text-slate-400 shadow-xs focus:bg-white focus:border-blue-900 focus:ring-blue-900 text-sm">
                        </div>
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-200/80 flex flex-wrap items-center justify-end gap-3">
                        <button type="reset"
                            class="inline-flex items-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-900/30 transition">
                            Reset
                        </button>

                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-950 text-sm font-semibold text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span>Kirim Permintaan</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card Tabel Daftar Riwayat Permintaan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between bg-slate-50/70">
                    <div>
                        <h3 class="text-base sm:text-lg font-semibold text-slate-900">
                            Daftar Riwayat Permintaan
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Permintaan berstatus <span class="font-semibold text-amber-700">Belum Disetujui</span> dapat diubah atau dihapus sebelum diverifikasi
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-blue-950 text-white">
                            <tr>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Nomor</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Uraian</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Jumlah & Satuan</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Keterangan</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($permintaans as $item)
                            <tr class="hover:bg-amber-50/35 transition-colors">
                                <td class="px-4 py-3.5 text-slate-600 font-mono text-xs">{{ $item->id }}</td>
                                <td class="px-4 py-3.5 font-semibold text-blue-950 whitespace-nowrap">{{ $item->nomor }}</td>
                                <td class="px-4 py-3.5 text-slate-800 font-medium">{{ $item->uraian }}</td>
                                <td class="px-4 py-3.5 text-slate-700 whitespace-nowrap">
                                    <span class="font-semibold text-slate-900">{{ $item->jumlah }}</span>
                                    <span class="text-slate-500">{{ $item->satuan }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $item->keterangan ?? '-' }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($item->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                            Sudah Disetujui
                                        </span>
                                    @elseif($item->status === 'ditolak')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-900 border border-amber-300/70">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Belum Disetujui
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($item->status === 'pending')
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('permintaan.edit', $item) }}"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-400 text-blue-950 text-xs font-semibold hover:bg-amber-500 transition shadow-2xs">
                                                Edit
                                            </a>

                                            <form action="{{ route('permintaan.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus permintaan {{ $item->nomor }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 transition shadow-2xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-xs font-medium text-slate-400">
                                            Terkunci
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                    Belum ada permintaan barang yang tercatat.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
