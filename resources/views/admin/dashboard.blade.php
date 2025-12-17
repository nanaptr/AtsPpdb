<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PPDB</title>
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
                <a href="{{ route('admin.dashboard') }}"
                    class="block px-5 py-3 rounded-xl hover:bg-blue-600 hover:scale-105 transition">
                    🏠 Dashboard
                </a>
                <a href="{{ route('admin.students.index') }}"
                    class="block px-5 py-3 rounded-xl hover:bg-blue-600 hover:scale-105 transition">
                    🎓 Manage Students
                </a>
                <a href="{{ route('register') }}"
                    class="block px-5 py-3 rounded-xl hover:bg-blue-600 hover:scale-105 transition">
                    👤 Manage Account
                </a>
                <a href="{{ route('reports.documents') }}"
                    class="block px-5 py-3 rounded-xl hover:bg-blue-600 hover:scale-105 transition">
                    📊 Reports
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="p-4 border-t border-blue-500">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 py-2 rounded-lg">Logout</button>
            </form>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8 overflow-y-auto">

            <!-- NAVBAR -->
            <header class="flex items-center justify-between bg-white shadow p-4 rounded-xl mb-6">
                <h1 class="text-2xl font-semibold text-gray-700">Dashboard</h1>
                <div class="flex items-center space-x-3">
                    <span class="text-gray-600">Halo, <strong>{{ Auth::user()->name ?? 'Admin' }}</strong></span>
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="w-10 h-10 rounded-full">
                </div>
            </header>

            <!-- STATISTIC CARDS -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-gray-500">Total Siswa</h3>
                    <p class="text-3xl font-bold text-blue-700 mt-2">
                        {{ $totalStudents ?? 0 }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-gray-500">Laki-laki</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ $male ?? 0 }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-gray-500">Perempuan</h3>
                    <p class="text-3xl font-bold text-pink-600 mt-2">
                        {{ $female ?? 0 }}
                    </p>
                </div>
            </section>

            <!-- CHARTS -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <!-- Bar Chart -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4">Pendaftaran Per Bulan</h2>
                    <canvas id="studentsPerMonth"></canvas>
                </div>

                <!-- Pie Chart -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4">Perbandingan Jenis Kelamin</h2>
                    <canvas id="genderChart"></canvas>
                </div>

            </section>

            <!-- TABLE -->
            <section class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Latest Students</h2>

                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="py-2 px-3 border-b">Name</th>
                            <th class="py-2 px-3 border-b">NISN</th>
                            <th class="py-2 px-3 border-b">Email</th>
                            <th class="py-2 px-3 border-b">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="py-2 px-3 border-b">{{ $student->name }}</td>
                                <td class="py-2 px-3 border-b">{{ $student->nisn }}</td>
                                <td class="py-2 px-3 border-b">{{ $student->email }}</td>
                                <td class="py-2 px-3 border-b">
                                    <a href="{{ route('admin.students.edit', $student->id) }}"
                                        class="text-blue-600 hover:underline">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-gray-500 py-4">Belum ada data siswa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </section>

        </main>
    </div>

    <!-- CHART.JS SCRIPT -->
    <script>
        // Bar Chart
        const ctx = document.getElementById('studentsPerMonth');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: @json($months),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>

</body>

</html>
