@extends('layouts.app')

@section('content')
<div class="bg-slate-900 min-h-screen flex items-center justify-center font-sans">

    {{-- Card Form --}}
    <div class="bg-slate-800 p-8 rounded-2xl shadow-2xl w-full max-w-md">

        <h1 class="text-3xl font-bold mb-6 text-center text-white">Edit Mata Kuliah</h1>

        <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label for="nama_mk" class="block mb-2 text-sm font-medium text-gray-300">Nama Mata Kuliah</label>
                <input type="text" id="nama_mk" name="nama_mk" value="{{ $mk->nama_mk }}" class="bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-300" required>
            </div>

            <div>
                <label for="sks" class="block mb-2 text-sm font-medium text-gray-300">Jumlah SKS</label>
                <input type="number" id="sks" name="sks" value="{{ $mk->sks }}" class="bg-slate-700 border border-slate-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 transition duration-300" required>
            </div>

            <button type="submit" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-800 font-medium rounded-lg text-sm px-5 py-3 text-center transition duration-300">
                Update Data
            </button>
        </form>
    </div>
</div>
@endsection