<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Buat Pengguna Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex flex-col min-h-screen bg-gradient-to-br from-gray-900 via-teal-900 to-gray-800">
    @include('components.navbar')

    <main class="flex-grow flex items-center justify-center py-12">
        <div class="w-full max-w-md bg-gray-800 rounded-xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-center text-white mb-6">Buat Pengguna Baru</h1>

            <form action="{{ route('user.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="nama" class="block text-gray-300 mb-2">Nama:</label>
                    <input type="text" id="nama" name="nama"
                        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-gray-100 focus:outline-none focus:ring-2 focus:ring-teal-400"
                        required>
                </div>

                <div>
                    <label for="npm" class="block text-gray-300 mb-2">NPM:</label>
                    <input type="text" id="npm" name="npm"
                        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-gray-100 focus:outline-none focus:ring-2 focus:ring-teal-400"
                        required>
                </div>

                <div>
                    <label for="kelas" class="block text-gray-300 mb-2">Kelas:</label>
                    <select name="kelas_id" id="kelas_id"
                        class="w-full px-4 py-2 rounded-lg bg-gray-700 text-gray-100 focus:outline-none focus:ring-2 focus:ring-teal-400">
                        @foreach ($kelas as $kelasItem)
                        <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-center">
                    <button type="submit"
                        class="px-6 py-2 bg-teal-600 text-white rounded-lg shadow hover:bg-teal-500 transition">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('components.footer')
</body>

</html>