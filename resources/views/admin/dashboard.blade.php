<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PPDB</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-blue-500">
            PPDB Admin
        </div>

        <nav class="flex-1 px-4 py-6 space-y-3 text-lg font-medium">
            <a href="{{ route('admin.dashboard') }}" class="block px-5 py-3 rounded-xl hover:bg-blue-600 transition">
                🏠 Dashboard
            </a>
            <a href="{{ route('admin.students.index') }}" class="block px-5 py-3 rounded-xl hover:bg-blue-600 transition">
                🎓 Manage Students
            </a>
            <a href="{{ route('register') }}" class="block px-5 py-3 rounded-xl hover:bg-blue-600 transition">
                👤 Manage Account
            </a>
            {{-- <a href="{{ route('reports.documents') }}" class="block px-5 py-3 rounded-xl hover:bg-blue-600 transition">
                📊 Reports
            </a> --}}
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="p-4 border-t border-blue-500">
            @csrf
            <button class="w-full bg-red-500 hover:bg-red-600 py-2 rounded-lg">Logout</button>
        </form>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-8 overflow-y-auto">

        <!-- HEADER -->
        <header class="flex justify-between items-center bg-white shadow p-4 rounded-xl mb-6">
            <h1 class="text-2xl font-semibold text-gray-700">Dashboard</h1>
            <div class="flex items-center gap-3">
                <span class="text-gray-600">
                    Halo, <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                </span>
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     class="w-10 h-10 rounded-full">
            </div>
        </header>

        <!-- STAT -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-gray-500">Total Siswa</h3>
                <p class="text-3xl font-bold text-blue-700 mt-2">{{ $totalStudents }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-gray-500">Laki-laki</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $male }}</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-gray-500">Perempuan</h3>
                <p class="text-3xl font-bold text-pink-600 mt-2">{{ $female }}</p>
            </div>
        </section>

        <!-- CHART -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Pendaftaran Per Bulan</h2>
                <canvas id="studentsPerMonth"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Perbandingan Jenis Kelamin</h2>
                <canvas id="genderChart"></canvas>
            </div>
        </section>

        <!-- TABLE -->
        <section class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Latest Students</h2>

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">NISN</th>
                        <th class="p-2 border">Email</th>
                        <th class="p-2 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="p-2 border">{{ $student->name }}</td>
                            <td class="p-2 border">{{ $student->nisn }}</td>
                            <td class="p-2 border">{{ $student->email }}</td>
                            <td class="p-2 border">
                                <a href="{{ route('admin.students.edit', $student->id) }}"
                                   class="text-blue-600 underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-gray-500">
                                Belum ada data siswa
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>
</div>

<!-- BAR CHART -->
<script>
new Chart(document.getElementById('studentsPerMonth'), {
    type: 'bar',
    data: {
        labels: @json($months),
        datasets: [{
            label: 'Jumlah Siswa',
            data: @json($counts),
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<!-- GENDER CHART -->
<script>
new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            data: [{{ $male }}, {{ $female }}]
        }]
    },
    options: {
        responsive: true
    }
});
</script>

</body>
</html>
