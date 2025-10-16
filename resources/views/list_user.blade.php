@extends('layouts.app')

@section('content')
<div class="bg-slate-900 min-h-screen flex items-center justify-center font-sans py-12">

    {{-- Card Table --}}
    <div class="bg-slate-800 p-8 rounded-2xl shadow-2xl w-full max-w-4xl">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-white">Daftar Mahasiswa</h1>
            <a href="{{ route('user.create') }}" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg focus:ring-4 focus:ring-blue-800 transition duration-300">
                + Tambah Mahasiswa
            </a>
        </div>

        {{-- Container untuk membuat tabel responsif --}}
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table class="w-full text-sm text-left text-gray-300">
                <thead class="text-xs text-gray-100 uppercase bg-slate-700">
                    <tr>
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Nama</th>
                        <th scope="col" class="px-6 py-4">NPM</th>
                        <th scope="col" class="px-6 py-4">Kelas</th>
                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr class="bg-slate-800 border-b border-slate-700 hover:bg-slate-600 transition duration-300">
                        <td class="px-6 py-4 font-medium text-white">{{ $user->id }}</td>
                        <td class="px-6 py-4">{{ $user->nama }}</td>
                        <td class="px-6 py-4">{{ $user->nim }}</td>
                        <td class="px-6 py-4">{{ $user->kelas->nama_kelas }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-4">
                                <a href="{{ route('user.edit', $user->id) }}" class="font-medium text-blue-500 hover:underline">Edit</a>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-500 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr class="bg-slate-800 border-b border-slate-700">
                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection