<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Permintaan Barang Disetujui</h2>
            <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">
                Cetak Laporan
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nomor</th>
                            <th class="px-4 py-3 text-left">Bidang Peminta</th>
                            <th class="px-4 py-3 text-left">Uraian Barang</th>
                            <th class="px-4 py-3 text-left">Jumlah</th>
                            <th class="px-4 py-3 text-left">Keterangan</th>
                            <th class="px-4 py-3 text-left">Tanggal Disetujui</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($laporans as $l)
                        <tr>
                            <td class="px-4 py-3">{{ $l->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $l->nomor }}</td>
                            <td class="px-4 py-3">{{ $l->bidangAsal->nama_bidang }}</td>
                            <td class="px-4 py-3">{{ $l->uraian }}</td>
                            <td class="px-4 py-3">{{ $l->jumlah }} {{ $l->satuan }}</td>
                            <td class="px-4 py-3">{{ $l->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $l->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">Belum ada data laporan yang disetujui.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
