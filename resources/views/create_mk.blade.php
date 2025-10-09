@extends('layouts.app')
@section('content')

<div class="container">
    <h1>Create Mata Kuliah Baru</h1>

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_mk">Nama Mata Kuliah</label><br>
            <input type="text" id="nama_mk" name="nama_mk" required><br><br>
        </div>
        <div class="mb-3">
            <label for="sks">SKS</label><br>
            <input type="number" id="sks" name="sks" required><br><br>
        </div>
        <button type="submit">Submit</button>
    </form>
</div>

@endsection