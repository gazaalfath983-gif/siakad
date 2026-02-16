<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Akademik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom responsive sidebar styles */
        .sidebar {
            width: 16rem;
            min-width: 0;
            transition: transform 0.3s ease;
            z-index: 40;
        }
        .sidebar-closed {
            transform: translateX(-100%);
        }
        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                background: #fff;
                box-shadow: 0 0 10px rgba(0,0,0,0.05);
            }
            .main-content {
                margin-left: 0;
            }
        }
        @media (min-width: 1024px) {
            .sidebar {
                transform: none !important;
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                background: #fff;
                box-shadow: 0 0 10px rgba(0,0,0,0.05);
            }
            .main-content {
                margin-left: 16rem;
            }
        }
        .sidebar-toggle {
            display: none;
        }
        @media (max-width: 1024px) {
            .sidebar-toggle {
                display: inline-flex;
            }
        }
    </style>
</head>
<body class="font-inter bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar bg-white shadow-md sidebar-closed lg:transform-none lg:sidebar" aria-label="Sidebar">
            <div class="p-4">
                <h1 class="text-2xl font-bold text-blue-600">Sistem Akademik</h1>
            </div>
            <nav class="mt-6 pt-10">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('tahun-ajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('tahun-ajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Tahun Ajaran</span>
                </a>
                <a href="{{ route('jenis-kegiatan.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('jenis-kegiatan.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Jenis Kegiatan</span>
                </a>
                <a href="{{ route('kalender-akademik.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kalender-akademik.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kalender Akademik</span>
                </a>
                <a href="{{ route('kelas.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kelas.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kelas</span>
                </a>
                <a href="{{ route('kategori-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kategori-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kategori Pelajaran</span>
                </a>
                <a href="{{ route('mata-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Mata Pelajaran</span>
                </a>
                <a href="{{ route('kurikulum.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kurikulum.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kurikulum</span>
                </a>
                <a href="{{ route('jadwal-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('jadwal-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Jadwal Pelajaran</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('laporan.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Laporan</span>
                </a>
                @elseif(auth()->user()->role === 'guru')
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>dashboard</span>
                </a>
                <a href="{{ route('mata-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Mata Pelajaran</span>
                </a>
                <a href="{{ route('jadwal-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('jadwal-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Jadwal Mengajar</span>
                </a>
                <a href="{{ route('kurikulum.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kurikulum.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kurikulum</span>
                </a>
                 <a href="{{ route('kalender-akademik.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kurikulum.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kalender Akademik</span>
                </a>
                @elseif(auth()->user()->role === 'santri')
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('mata-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>dashboard</span>
                </a>
                <a href="{{ route('jadwal-pelajaran.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('jadwal-pelajaran.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Jadwal Pelajaran</span>
                </a>
                <a href="{{ route('kalender-akademik.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 {{ request()->routeIs('kalender-akademik.*') ? 'bg-blue-100 text-blue-600' : '' }}">
                    <span>Kalender Akademik</span>
                </a>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="main-content flex-1 overflow-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center px-6 py-4">
                    <div class="flex items-center">
                        <button class="sidebar-toggle mr-4 p-2 rounded-lg text-blue-600 bg-blue-50 lg:hidden" onclick="toggleSidebar()">
                            ☰
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-blue-600">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-25 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('sidebar-closed');
            overlay.classList.toggle('hidden');
        }
        // Auto-close sidebar on navigation (optional, improve UX)
        document.querySelectorAll('#sidebar nav a').forEach(link => {
            link.addEventListener('click', () => {
                if(window.innerWidth < 1024) {
                    toggleSidebar();
                }
            });
        });
        function confirmDelete(event, formId) {
            event.preventDefault();
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                document.getElementById(formId).submit();
            }
        }
    </script>
</body>
</html>