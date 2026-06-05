<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD Data Mahasiswa</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Mahasiswa</h2>
            <a href="{{ route('mahasiswa.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Tambah Mahasiswa</a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-700 p-3 rounded-lg mb-4 text-sm border border-emerald-100">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <th class="p-4">NIM</th>
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Program Studi</th>
                        <th class="p-4">Angkatan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    @forelse($mahasiswas as $mahasiswa)
                    <tr class="hover:bg-gray-50/70 transition">
                        <td class="p-4 font-mono text-gray-600">{{ $mahasiswa->nim }}</td>
                        <td class="p-4 font-medium text-gray-900">{{ $mahasiswa->nama }}</td>
                        <td class="p-4 text-gray-500">{{ $mahasiswa->email }}</td>
                        <td class="p-4"><span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded text-xs">{{ $mahasiswa->prodi }}</span></td>
                        <td class="p-4 text-gray-500">{{ $mahasiswa->angkatan }}</td>
                        <td class="p-4 flex justify-center gap-2">
                            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="text-amber-600 hover:text-amber-700 font-medium text-xs bg-amber-50 px-2.5 py-1.5 rounded">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-xs bg-red-50 px-2.5 py-1.5 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-400">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>