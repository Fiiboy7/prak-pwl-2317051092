<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex flex-col min-h-screen bg-gradient-to-br from-gray-900 via-emerald-900 to-gray-800">

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Content --}}
    <main class="flex-grow">
        <div class="container mx-auto px-6 py-10">
            <h1 class="text-3xl font-semibold text-white text-center mb-8">Daftar Mahasiswa</h1>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse rounded-lg overflow-hidden shadow-lg">
                    <thead class="bg-gray-700 text-gray-200">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">NPM</th>
                            <th class="px-6 py-3">Kelas</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800 text-gray-100">
                        @foreach ($users as $user)
                        <tr class="hover:bg-gray-700 transition-colors">
                            <td class="px-6 py-3">{{ $user->id }}</td>
                            <td class="px-6 py-3">{{ $user->nama }}</td>
                            <td class="px-6 py-3">{{ $user->nim }}</td>
                            <td class="px-6 py-3">{{ $user->nama_kelas }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    @include('components.footer')

</body>

</html>