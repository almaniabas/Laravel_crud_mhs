<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-xl font-bold mb-6 text-gray-800">Ubah Data Mahasiswa</h2>
        
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="w-full border border-gray-200 p-2 rounded-lg mt-1 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="w-full border border-gray-200 p-2 rounded-lg mt-1 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ $mahasiswa->email }}" class="w-full border border-gray-200 p-2 rounded-lg mt-1 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <input type="text" name="prodi" value="{{ $mahasiswa->prodi }}" class="w-full border border-gray-200 p-2 rounded-lg mt-1 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Angkatan</label>
                    <input type="number" name="angkatan" value="{{ $mahasiswa->angkatan }}" class="w-full border border-gray-200 p-2 rounded-lg mt-1 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
                </div>
            </div>
            <div class="flex gap-2 justify-end pt-4">
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-amber-600 transition">Perbarui Data</button>
            </div>
        </form>
    </div>
</body>
</html>