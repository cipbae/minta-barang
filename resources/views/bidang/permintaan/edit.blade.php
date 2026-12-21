<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Permintaan Barang - {{ $permintaan->nomor }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('permintaan.update', $permintaan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="nomor" class="block text-sm font-medium text-gray-700">ID / Nomor Permintaan</label>
                            <input type="text" id="nomor" name="nomor" value="{{ old('nomor', $permintaan->nomor) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="bidang_tujuan_id" class="block text-sm font-medium text-gray-700">Tujuan (Bidang Utama)</label>
                            <select id="bidang_tujuan_id" name="bidang_tujuan_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($bidangUtama as $bu)
                                    <option value="{{ $bu->id }}" {{ old('bidang_tujuan_id', $permintaan->bidang_tujuan_id) == $bu->id ? 'selected' : '' }}>
                                        {{ $bu->nama_bidang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="uraian" class="block text-sm font-medium text-gray-700">Uraian Barang</label>
                            <input type="text" id="uraian" name="uraian" value="{{ old('uraian', $permintaan->uraian) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $permintaan->jumlah) }}" min="1" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="satuan" class="block text-sm font-medium text-gray-700">Satuan</label>
                            <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $permintaan->satuan) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $permintaan->keterangan) }}" placeholder="Opsional"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                        <a href="{{ route('permintaan.index') }}"
                            class="px-4 py-2 rounded-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-5 py-2 rounded-md bg-indigo-600 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
