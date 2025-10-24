<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Rumah Sakit Puri Asih - Monitoring data pasien harian dan perbandingan kunjungan poli 2025">
    <meta name="keywords" content="rumah sakit, dashboard, puri asih, monitoring pasien, kunjungan poli 2025">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard RS Puri Asih - Monitoring Pasien 2025</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js untuk visualisasi data -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Font Awesome untuk icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Medical Blue Palette - Clean & Professional */
            --primary-blue: #0284c7;      /* Sky Blue 600 */
            --primary-dark: #0c4a6e;      /* Sky Blue 900 */
            --primary-light: #38bdf8;     /* Sky Blue 400 */
            --accent-blue: #0ea5e9;       /* Sky Blue 500 */
            --secondary-blue: #075985;    /* Sky Blue 800 */
            --light-blue: #e0f2fe;        /* Sky Blue 50 */
            --bg-primary: #f0f9ff;        /* Sky Blue 50 */
            --bg-secondary: #ffffff;
            --text-primary: #0c4a6e;
            --text-secondary: #64748b;
            --border-color: #bae6fd;      /* Sky Blue 200 */
            --success: #0891b2;           /* Cyan 600 */
            --info: #06b6d4;              /* Cyan 500 */
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
        }

        /* Modern Card Design */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        /* Medical Blue Gradient Backgrounds - Clean & Minimalist */
        .gradient-blue-primary {
            background: linear-gradient(135deg, #0284c7 0%, #0c4a6e 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-blue-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.2), transparent 60%);
            opacity: 0.9;
        }

        .gradient-blue-light {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-blue-light::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at top left, rgba(125, 211, 252, 0.25), transparent 65%);
        }

        .gradient-cyan {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-cyan::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at bottom right, rgba(103, 232, 249, 0.2), transparent 60%);
        }

        .gradient-blue-accent {
            background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-blue-accent::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(186, 230, 253, 0.3), transparent 55%);
        }

        .gradient-blue-dark {
            background: linear-gradient(135deg, #075985 0%, #0c4a6e 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-blue-dark::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at top left, rgba(14, 165, 233, 0.2), transparent 60%);
        }

        .gradient-info {
            background: linear-gradient(135deg, #22d3ee 0%, #06b6d4 100%);
            position: relative;
            overflow: hidden;
        }

        .gradient-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at bottom left, rgba(165, 243, 252, 0.25), transparent 60%);
        }

        /* Glassmorphism Effect - Medical White */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(186, 230, 253, 0.3);
            box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.05);
        }

        /* Clean Medical Card */
        .medical-card {
            background: white;
            border: 1px solid rgba(186, 230, 253, 0.5);
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08);
        }

        /* Loading Animation */
        .loading-skeleton {
            background: linear-gradient(90deg, rgba(255,255,255,0.15) 25%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0.15) 75%);
            background-size: 200% 100%;
            animation: loading 1.8s ease-in-out infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Fade In Animation */
        .fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px);
            }
            to { 
                opacity: 1; 
                transform: translateY(0);
            }
        }

        /* Clock Widget */
        .clock-pulse {
            animation: clockPulse 3s ease-in-out infinite;
        }

        @keyframes clockPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.08); opacity: 0.9; }
        }

        .clock-widget {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .clock-widget:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.15);
        }

        /* Mobile Menu */
        .mobile-menu-slide {
            animation: slideInRight 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .mobile-menu-close {
            animation: slideOutRight 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .menu-backdrop {
            animation: fadeInBackdrop 0.3s ease-out;
        }

        @keyframes fadeInBackdrop {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Responsive Typography */
        @media (max-width: 640px) {
            .card-hover:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }

        /* Modern Table Styles - Medical Blue */
        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background-color: #f0f9ff;
            transform: scale(1.01);
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 1.5rem;
        }

        /* Print Styles */
        @media print {
            body {
                background: white !important;
            }
            
            .glass-effect {
                background: white !important;
                backdrop-filter: none !important;
            }
            
            nav, footer, button {
                display: none !important;
            }
            
            .card-hover, .table-modern tbody tr {
                box-shadow: none !important;
                transform: none !important;
            }
            
            .gradient-slate, .gradient-violet, .gradient-emerald, 
            .gradient-amber, .gradient-indigo, .gradient-teal {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        /* Custom Scrollbar - Medical Blue */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e0f2fe;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #7dd3fc;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #38bdf8;
        }

        /* Focus States for Accessibility */
        button:focus, a:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    
    <!-- Navigation Bar -->
    <nav class="glass-effect shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Title -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <!-- Logo Image (Responsive) -->
                    <div class="flex-shrink-0">
                        <img src="{{ asset('images/puri-asih.jpeg') }}" 
                             alt="Logo RS Puri Asih" 
                             class="h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14 object-contain"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <!-- Fallback jika logo tidak ada -->
                        <div class="hidden bg-gradient-to-br from-sky-600 to-sky-800 p-2 sm:p-2.5 rounded-xl shadow-lg h-10 w-10 sm:h-12 sm:w-12 items-center justify-center">
                            <i class="fas fa-hospital-alt text-white text-base sm:text-lg"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-sm sm:text-base lg:text-xl font-bold text-sky-900">RS Puri Asih</h1>
                        <p class="text-xs text-sky-700 hidden sm:block font-medium">Dashboard Monitoring 2025</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-3">
                    <!-- Clock Widget -->
                    <div class="bg-white rounded-xl px-4 py-2 border border-sky-200 clock-widget shadow-sm">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-sky-600 to-sky-700 p-2 rounded-lg clock-pulse shadow-md">
                                <i class="fas fa-clock text-white text-base"></i>
                            </div>
                            <div>
                                <div class="flex items-center space-x-2">
                                    <p class="text-base font-bold text-sky-900 tabular-nums" id="currentTime">--:--</p>
                                    <span class="text-xs font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">WIB</span>
                                </div>
                                <p class="text-xs text-sky-700 mt-0.5 font-medium" id="currentDate">-</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('laporan.bulanan') }}" class="bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-file-medical mr-2"></i>Laporan Bulanan
                    </a>
                    <button onclick="refreshDashboard()" class="bg-white hover:bg-sky-50 text-sky-700 border-2 border-sky-600 px-4 py-2.5 rounded-xl font-semibold shadow-sm hover:shadow-md transition-all duration-300">
                        <i class="fas fa-sync-alt mr-2" id="refreshIcon"></i>Refresh
                    </button>
                </div>

                <!-- Mobile Menu -->
                <div class="flex lg:hidden items-center space-x-2">
                    <!-- Mobile Clock (Compact) -->
                    <div class="bg-white rounded-lg px-2.5 py-1.5 border border-sky-200 shadow-sm">
                        <div class="flex items-center space-x-1.5">
                            <i class="fas fa-clock text-sky-600 text-sm"></i>
                            <p class="text-sm font-bold text-sky-900 tabular-nums" id="currentTimeMobile">--:--</p>
                            <span class="text-xs font-bold text-sky-700">WIB</span>
                        </div>
                    </div>
                    <!-- Hamburger Button -->
                    <button onclick="toggleMobileMenu()" class="text-sky-700 hover:text-sky-900 focus:outline-none p-2 rounded-lg hover:bg-sky-50 transition-all duration-200">
                        <i class="fas fa-bars text-lg" id="menuIcon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Backdrop -->
        <div id="menuBackdrop" class="fixed inset-0 bg-sky-900 bg-opacity-30 z-40 lg:hidden hidden menu-backdrop" onclick="toggleMobileMenu()"></div>

        <!-- Mobile Menu Dropdown - Slide from Right -->
        <div id="mobileMenu" class="fixed top-16 right-0 w-72 glass-effect shadow-2xl rounded-bl-3xl z-50 lg:hidden hidden mobile-menu-slide">
            <div class="p-5 space-y-3">
                <!-- Date Info -->
                <div class="pb-3 border-b border-sky-200">
                    <p class="text-xs text-sky-700 flex items-center font-medium">
                        <i class="far fa-calendar-alt mr-2 text-sky-600"></i>
                        <span id="currentDateMobile">-</span>
                    </p>
                </div>
                
                <!-- Menu Items -->
                <a href="{{ route('laporan.bulanan') }}" class="flex items-center w-full bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 text-white px-4 py-3 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-file-medical mr-3 text-lg"></i>
                    <span class="font-semibold">Laporan Bulanan</span>
                </a>
                
                <button onclick="refreshDashboard()" class="flex items-center w-full bg-white hover:bg-sky-50 text-sky-700 border-2 border-sky-600 px-4 py-3 rounded-xl transition-all duration-300">
                    <i class="fas fa-sync-alt mr-3 text-lg" id="refreshIconMobile"></i>
                    <span class="font-semibold">Refresh Data</span>
                </button>

                <!-- Close Button -->
                <button onclick="toggleMobileMenu()" class="flex items-center w-full text-sky-700 hover:text-sky-900 hover:bg-sky-50 px-4 py-3 rounded-xl transition-all duration-200">
                    <i class="fas fa-times mr-3 text-lg"></i>
                    <span class="font-semibold">Tutup Menu</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
        
        <!-- Header Section -->
        <div class="mb-6 sm:mb-8 lg:mb-10 fade-in">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-sky-900 mb-2">Dashboard Kunjungan Pasien</h2>
            <p class="text-sm sm:text-base lg:text-lg text-sky-700 font-medium">Monitoring data harian kunjungan pasien per poli dengan perbandingan minggu lalu</p>
        </div>

        <!-- Summary Cards - 2 kolom di mobile, compact -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            
            <!-- Card: Total Pasien Hari Ini -->
            <div class="gradient-blue-primary rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-2 sm:mb-3 relative z-10">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-user-injured text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-sky-100 text-xs font-semibold leading-tight">Total Pasien Hari Ini</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-2 relative z-10">
                    {{ $totalToday }}
                </h3>
                <div class="text-xs font-medium relative z-10">
                    @if($difference > 0)
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $difference }} (+{{ $percentageChange }}%) dari minggu lalu
                    @elseif($difference < 0)
                        <i class="fas fa-arrow-down mr-1"></i>{{ $difference }} ({{ $percentageChange }}%) dari minggu lalu
                    @else
                        <i class="fas fa-minus mr-1"></i>Sama dengan minggu lalu
                    @endif
                </div>
            </div>

            <!-- Card: Total Pasien Minggu Lalu (Hari Sama) -->
            <div class="gradient-blue-light rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-2 sm:mb-3 relative z-10">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-calendar-week text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-sky-100 text-xs font-semibold leading-tight">Minggu Lalu ({{ $lastWeekDayName }})</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-2 relative z-10">
                    {{ $totalLastWeek }}
                </h3>
                <div class="text-xs font-medium relative z-10">
                    <i class="far fa-calendar-alt mr-1"></i>{{ $lastWeekDate }}
                </div>
            </div>

            <!-- Card: Poli Tersibuk -->
            <div class="gradient-cyan rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-2 sm:mb-3 relative z-10">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-chart-line text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-cyan-100 text-xs font-semibold leading-tight">Poli Tersibuk</p>
                </div>
                <h3 class="text-base sm:text-xl lg:text-2xl font-black mb-2 leading-tight relative z-10">
                    {{ $busiestPoli ? $busiestPoli['name'] : '-' }}
                </h3>
                <div class="text-xs font-medium relative z-10">
                    {{ $busiestPoli ? $busiestPoli['count'] . ' pasien hari ini' : '-' }}
                </div>
            </div>

            <!-- Card: Selisih -->
            <div class="gradient-blue-accent rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-2 sm:mb-3 relative z-10">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-balance-scale text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-sky-100 text-xs font-semibold leading-tight">Selisih</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-2 relative z-10">
                    {{ $difference > 0 ? '+' . $difference : $difference }}
                </h3>
                <div class="text-xs font-medium relative z-10">
                    Perbandingan dengan minggu lalu
                </div>
            </div>

        </div>

        <!-- Additional Statistics Cards (Baris 2) - 2 kolom di mobile -->
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            
            <!-- Card: Pasien Baru & Kontrol -->
            <div class="gradient-blue-dark rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-3 sm:mb-4 relative z-10">
                    <p class="text-sky-100 text-xs sm:text-sm font-semibold leading-tight">Pasien Baru & Kontrol</p>
                    <p class="text-xs text-sky-200 mt-1 font-medium hidden sm:block">Hari ini</p>
                </div>
                <div class="flex justify-around items-center py-1 sm:py-2 relative z-10">
                    <div class="text-center flex-1">
                        <p class="text-xs text-sky-200 mb-1 font-semibold">Baru</p>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black">
                            {{ $pasienBaru }}
                        </h3>
                    </div>
                    <div class="text-2xl sm:text-3xl text-sky-300 opacity-50 px-2 sm:px-3">|</div>
                    <div class="text-center flex-1">
                        <p class="text-xs text-sky-200 mb-1 font-semibold">Kontrol</p>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black">
                            {{ $pasienKontrol }}
                        </h3>
                    </div>
                </div>
                <div class="mt-3 sm:mt-4 pt-2 sm:pt-3 border-t border-sky-400 border-opacity-40 text-center text-xs font-medium relative z-10">
                    <span class="hidden sm:inline">
                        {{ $pasienBaru + $pasienKontrol > 0 ? round(($pasienBaru / ($pasienBaru + $pasienKontrol)) * 100) . '% pasien baru dari total kunjungan' : '-' }}
                    </span>
                    <span class="sm:hidden text-sky-200">...</span>
                </div>
            </div>

            <!-- Card: Total Pasien Bulan Ini -->
            <div class="gradient-info rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white card-hover fade-in relative z-10">
                <div class="mb-2 sm:mb-3 relative z-10">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-calendar-check text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-cyan-100 text-xs font-semibold leading-tight">Total Bulan Ini</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-2 relative z-10">
                    {{ number_format($totalMonthly) }}
                </h3>
                <div class="text-xs font-medium relative z-10">
                    <i class="far fa-calendar-alt mr-1"></i>{{ $currentMonth }}
                </div>
            </div>

        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 mb-8">
            
            <!-- Chart: Perbandingan Per Poli -->
            <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 fade-in">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
                    <h3 class="text-lg sm:text-xl font-bold text-sky-900">Perbandingan Kunjungan Per Poli</h3>
                    <span class="text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-200 px-3 py-1.5 rounded-full whitespace-nowrap self-start sm:self-auto">Hari Ini & Minggu Lalu</span>
                </div>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="poliComparisonChart"></canvas>
                </div>
            </div>

            <!-- Chart: Trend Kunjungan -->
            <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 fade-in">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
                    <h3 class="text-lg sm:text-xl font-bold text-sky-900">Trend Kunjungan Harian</h3>
                    <span class="text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-200 px-3 py-1.5 rounded-full whitespace-nowrap self-start sm:self-auto">7 Hari Terakhir</span>
                </div>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Detail Table Per Poli -->
        <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 fade-in">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
                <h3 class="text-lg sm:text-xl font-bold text-sky-900">Detail Kunjungan Per Poli</h3>
                <div class="flex space-x-2 sm:space-x-3">
                    <button onclick="exportToCSV()" class="text-xs sm:text-sm font-semibold text-sky-700 hover:text-sky-900 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-file-csv mr-1"></i><span class="hidden sm:inline">Export CSV</span><span class="sm:hidden">CSV</span>
                    </button>
                    <button onclick="printTable()" class="text-xs sm:text-sm font-semibold text-sky-700 hover:text-sky-900 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-print mr-1"></i><span class="hidden sm:inline">Print</span><span class="sm:hidden">Print</span>
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto -mx-5 sm:mx-0 sm:rounded-xl">
                <table class="min-w-full divide-y divide-sky-200 table-modern" id="poliTable">
                    <thead class="bg-gradient-to-r from-sky-50 to-sky-100">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-bold text-sky-900 uppercase tracking-wider">No</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-bold text-sky-900 uppercase tracking-wider">Nama Poli</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center text-xs font-bold text-sky-900 uppercase tracking-wider">Hari Ini</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center text-xs font-bold text-sky-900 uppercase tracking-wider hidden md:table-cell">Minggu Lalu</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center text-xs font-bold text-sky-900 uppercase tracking-wider hidden lg:table-cell">Selisih</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center text-xs font-bold text-sky-900 uppercase tracking-wider">Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-sky-100" id="poliTableBody">
                        @foreach($poliComparison as $index => $item)
                        <tr class="hover:bg-sky-50 transition-all duration-200">
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm font-semibold text-sky-900">{{ $index + 1 }}</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="text-xs sm:text-sm font-bold text-sky-900">{{ $item['nama_poli'] }}</div>
                                <div class="text-xs text-sky-600 font-medium mt-0.5">{{ $item['kode_poli'] }}</div>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-center">
                                <span class="text-base sm:text-lg font-black text-sky-700">{{ $item['today'] }}</span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-center hidden md:table-cell">
                                <span class="text-base sm:text-lg font-bold text-sky-600">{{ $item['last_week'] }}</span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-center hidden lg:table-cell">
                                <span class="text-base sm:text-lg font-black {{ $item['difference'] > 0 ? 'text-cyan-600' : ($item['difference'] < 0 ? 'text-red-600' : 'text-sky-600') }}">
                                    {{ $item['difference'] > 0 ? '+' . $item['difference'] : $item['difference'] }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap text-center">
                                @if($item['difference'] > 0)
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs font-bold bg-cyan-100 text-cyan-800 shadow-sm border border-cyan-200">
                                        <i class="fas fa-arrow-up mr-1"></i>{{ $item['percentage_change'] }}%
                                    </span>
                                @elseif($item['difference'] < 0)
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 shadow-sm border border-red-200">
                                        <i class="fas fa-arrow-down mr-1"></i>{{ $item['percentage_change'] }}%
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 sm:px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-700 shadow-sm border border-sky-200">
                                        <i class="fas fa-minus mr-1"></i>0%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="glass-effect shadow-lg mt-12 sm:mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="text-center text-sky-700 text-xs sm:text-sm">
                <p class="font-semibold">&copy; 2025 Rumah Sakit Puri Asih. All rights reserved.</p>
                <p class="mt-2 text-sky-600 font-medium">Dashboard Monitoring Pasien - Muhammad Nur Fadillah</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Data dari PHP (server-side)
        const poliComparisonData = @json($poliComparison);
        const trendData = @json($trend);
        
        // Global variables
        let poliComparisonChart = null;
        let trendChart = null;

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            setInterval(updateDateTime, 60000); // Update setiap 1 menit
            
            // Render charts dengan data dari server
            renderPoliComparisonChart();
            renderTrendChart();
        });

        // Update tanggal dan waktu
        function updateDateTime() {
            const now = new Date();
            
            // Format waktu: HH:MM (tanpa detik)
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const timeString = `${hours}:${minutes}`;
            
            // Update desktop clock
            if (document.getElementById('currentTime')) {
                document.getElementById('currentTime').textContent = timeString;
            }
            
            // Update mobile clock
            if (document.getElementById('currentTimeMobile')) {
                document.getElementById('currentTimeMobile').textContent = timeString;
            }
            
            // Format tanggal: Hari, DD Bulan YYYY
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            const formattedDate = now.toLocaleDateString('id-ID', options);
            
            if (document.getElementById('currentDate')) {
                document.getElementById('currentDate').textContent = formattedDate;
            }
            
            if (document.getElementById('currentDateMobile')) {
                document.getElementById('currentDateMobile').textContent = formattedDate;
            }
        }

        // Toggle mobile menu with smooth animation
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const backdrop = document.getElementById('menuBackdrop');
            const icon = document.getElementById('menuIcon');
            
            if (menu.classList.contains('hidden')) {
                // Show menu
                backdrop.classList.remove('hidden');
                menu.classList.remove('hidden');
                menu.classList.remove('mobile-menu-close');
                menu.classList.add('mobile-menu-slide');
                icon.className = 'fas fa-times text-xl';
                // Prevent body scroll when menu is open
                document.body.style.overflow = 'hidden';
            } else {
                // Hide menu with animation
                menu.classList.remove('mobile-menu-slide');
                menu.classList.add('mobile-menu-close');
                icon.className = 'fas fa-bars text-xl';
                // Allow body scroll
                document.body.style.overflow = '';
                
                // Wait for animation to complete before hiding
                setTimeout(() => {
                    menu.classList.add('hidden');
                    backdrop.classList.add('hidden');
                    menu.classList.remove('mobile-menu-close');
                }, 300);
            }
        }

        // Render chart perbandingan poli
        function renderPoliComparisonChart() {
            const ctx = document.getElementById('poliComparisonChart');
            
            if (poliComparisonChart) {
                poliComparisonChart.destroy();
            }
            
            const labels = poliComparisonData.map(item => item.nama_poli);
            const todayDataValues = poliComparisonData.map(item => item.today);
            const lastWeekDataValues = poliComparisonData.map(item => item.last_week);
            
            poliComparisonChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Hari Ini',
                            data: todayDataValues,
                            backgroundColor: 'rgba(2, 132, 199, 0.9)',
                            borderColor: 'rgba(2, 132, 199, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Minggu Lalu',
                            data: lastWeekDataValues,
                            backgroundColor: 'rgba(148, 163, 184, 0.7)',
                            borderColor: 'rgba(148, 163, 184, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + ' pasien';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 5
                            }
                        }
                    }
                }
            });
        }

        // Render chart trend
        function renderTrendChart() {
            const ctx = document.getElementById('trendChart');
            
            if (trendChart) {
                trendChart.destroy();
            }
            
            const labels = trendData.map(item => item.date_formatted);
            const counts = trendData.map(item => item.count);
            
            trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Kunjungan',
                        data: counts,
                        borderColor: 'rgba(6, 182, 212, 1)',
                        backgroundColor: 'rgba(6, 182, 212, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'rgba(6, 182, 212, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Total: ' + context.parsed.y + ' pasien';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 10
                            }
                        }
                    }
                }
            });
        }

        // Refresh dashboard (reload page)
        function refreshDashboard() {
            const refreshIcon = document.getElementById('refreshIcon');
            const refreshIconMobile = document.getElementById('refreshIconMobile');
            
            // Show loading state
            if (refreshIcon) refreshIcon.className = 'fas fa-spinner fa-spin mr-2';
            if (refreshIconMobile) refreshIconMobile.className = 'fas fa-spinner fa-spin mr-3';
            
            // Reload page
            location.reload();
        }

        // Export to CSV dengan format tabel lengkap
        async function exportToCSV() {
            try {
                // Fetch complete data dari API
                const response = await fetch('/api/dashboard/export-csv');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    // Build CSV dengan format tabel yang terstruktur
                    let csv = '';
                    
                    // Header/Title
                    csv += 'LAPORAN KUNJUNGAN PASIEN HARIAN PER POLI\n';
                    csv += 'RUMAH SAKIT PURI ASIH\n';
                    csv += `Tanggal Export: ${new Date().toLocaleDateString('id-ID', {day: '2-digit', month: 'long', year: 'numeric'})}\n`;
                    csv += `Waktu: ${new Date().toLocaleTimeString('id-ID')}\n`;
                    csv += '\n';
                    
                // Info Periode
                csv += `Hari Ini (${data.periode.today_day_name}): ${data.periode.today}\n`;
                csv += `Minggu Lalu (${data.periode.last_week_day_name}): ${data.periode.last_week}\n`;
                csv += '\n';
                
                // Tabel Data Harian per Poli
                csv += '========================================\n';
                csv += 'PERBANDINGAN KUNJUNGAN PER POLI\n';
                csv += `Hari Ini (${data.periode.today_day_name}) vs Minggu Lalu (${data.periode.last_week_day_name})\n`;
                csv += '========================================\n';
                csv += 'No,Nama Poli,Kode Poli,Hari Ini,Minggu Lalu,Selisih,Perubahan (%),Status\n';
                
                let totalToday = 0;
                let totalLastWeek = 0;
                
                data.poli_harian.forEach((item, index) => {
                    totalToday += item.today;
                    totalLastWeek += item.last_week;
                    
                    const status = item.difference > 0 ? 'Naik' : 
                                  item.difference < 0 ? 'Turun' : 'Tetap';
                                  
                    csv += `${index + 1},"${item.nama_poli}",${item.kode_poli},${item.today},${item.last_week},${item.difference},${item.percentage_change}%,${status}\n`;
                });
                
                // Subtotal Harian
                csv += `,,TOTAL HARIAN,${totalToday},${totalLastWeek},${totalToday - totalLastWeek},,\n`;
                    csv += '\n';
                    
                    // Tabel Data Bulanan per Poli
                    csv += '========================================\n';
                    csv += 'DATA KUNJUNGAN BULANAN PER POLI\n';
                    csv += `Bulan: ${data.periode.bulan_tahun}\n`;
                    csv += '========================================\n';
                    csv += 'No,Nama Poli,Kode Poli,Total Pasien Bulan Ini,Rata-rata per Hari,Persentase (%)\n';
                    
                    let totalMonthly = 0;
                    
                    data.poli_bulanan.forEach((item, index) => {
                        totalMonthly += item.total_monthly;
                        const percentage = data.summary.total_monthly > 0 ? ((item.total_monthly / data.summary.total_monthly) * 100).toFixed(2) : 0;
                        const avgPerDay = (item.total_monthly / data.periode.jumlah_hari).toFixed(1);
                        
                        csv += `${index + 1},"${item.nama_poli}",${item.kode_poli},${item.total_monthly},${avgPerDay},${percentage}%\n`;
                    });
                    
                    // Subtotal Bulanan
                    csv += `,,TOTAL BULANAN,${data.summary.total_monthly},${data.summary.rata_rata_harian},,\n`;
                    csv += '\n';
                    
                // Summary
                csv += '========================================\n';
                csv += 'RINGKASAN\n';
                csv += '========================================\n';
                csv += `Total Kunjungan Hari Ini (${data.periode.today_day_name}),${totalToday}\n`;
                csv += `Total Kunjungan Minggu Lalu (${data.periode.last_week_day_name}),${totalLastWeek}\n`;
                csv += `Selisih,${totalToday - totalLastWeek}\n`;
                    csv += `Total Kunjungan Bulan Ini (${data.periode.bulan}),${data.summary.total_monthly}\n`;
                    csv += `Rata-rata Kunjungan per Hari,${data.summary.rata_rata_harian}\n`;
                    csv += `Pasien Baru Bulan Ini,${data.summary.pasien_baru}\n`;
                    csv += `Pasien Kontrol Bulan Ini,${data.summary.pasien_kontrol}\n`;
                    csv += `Poli Tersibuk Hari Ini,"${data.summary.poli_tersibuk.nama}",${data.summary.poli_tersibuk.jumlah} pasien\n`;
                    csv += '\n';
                    
                    // Footer
                    csv += '========================================\n';
                    csv += 'Dicetak oleh: Dashboard RS Puri Asih\n';
                    csv += `Timestamp: ${new Date().toISOString()}\n`;
                    
                    // Download
                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = `laporan-kunjungan-poli-${new Date().toISOString().split('T')[0]}.csv`;
                    link.click();
                    window.URL.revokeObjectURL(url);
                }
            } catch (error) {
                console.error('Error exporting CSV:', error);
                alert('Gagal export CSV. Silakan coba lagi.');
            }
        }

        // Print table
        function printTable() {
            window.print();
        }
    </script>
    
</body>
</html>

