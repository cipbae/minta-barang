<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Bidang Utama & Turunan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Form Tambah Bidang Utama -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-lg mb-4 text-indigo-700">Tambah Bidang Utama (Penyedia Barang)</h3>
                    <form action="{{ route('superadmin.bidang.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="tipe" value="utama">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Bidang Utama</label>
                            <input type="text" name="nama_bidang" required placeholder="Contoh: Bidang Logistik Utama"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                            Simpan Bidang Utama
                        </button>
                    </form>

                    <ul class="mt-6 divide-y divide-gray-200">
                        @foreach($bidangUtama as $bu)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $bu->nama_bidang }}</span>
                            <form action="{{ route('superadmin.bidang.destroy', $bu) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-sm hover:underline">Hapus</button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Form Tambah Bidang Turunan -->
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-lg mb-4 text-teal-700">Tambah Bidang Turunan (Peminta)</h3>
                    <form action="{{ route('superadmin.bidang.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="tipe" value="turunan">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Bidang Turunan</label>
                            <input type="text" name="nama_bidang" required placeholder="Contoh: Bidang 4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded-md hover:bg-teal-700">
                            Simpan Bidang Turunan
                        </button>
                    </form>

                    <ul class="mt-6 divide-y divide-gray-200">
                        @foreach($bidangTurunan as $bt)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $bt->nama_bidang }}</span>
                            <form action="{{ route('superadmin.bidang.destroy', $bt) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-sm hover:underline">Hapus</button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
