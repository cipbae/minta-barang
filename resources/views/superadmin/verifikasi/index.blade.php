<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi Permintaan Barang Masuk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Nomor</th>
                            <th class="px-4 py-3 text-left">Dari Bidang</th>
                            <th class="px-4 py-3 text-left">Uraian Barang</th>
                            <th class="px-4 py-3 text-left">Jumlah</th>
                            <th class="px-4 py-3 text-left">Keterangan</th>
                            <th class="px-4 py-3 text-left">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($permintaans as $p)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $p->nomor }}</td>
                            <td class="px-4 py-3">{{ $p->bidangAsal->nama_bidang }}</td>
                            <td class="px-4 py-3">{{ $p->uraian }}</td>
                            <td class="px-4 py-3">{{ $p->jumlah }} {{ $p->satuan }}</td>
                            <td class="px-4 py-3">{{ $p->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3 flex space-x-2">
                                <form action="{{ route('superadmin.verifikasi.update', $p) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">Setujui</button>
                                </form>
                                <form action="{{ route('superadmin.verifikasi.update', $p) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Tolak</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">Tidak ada permintaan yang menunggu verifikasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
