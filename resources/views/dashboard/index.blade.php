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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .stat-increase {
            animation: pulse-green 2s infinite;
        }
        
        .stat-decrease {
            animation: pulse-red 2s infinite;
        }
        
        @keyframes pulse-green {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        @keyframes pulse-red {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-hospital text-blue-600 text-2xl mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">RS Puri Asih</h1>
                        <p class="text-xs text-gray-500">Dashboard Monitoring</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900" id="currentDate"></p>
                        <p class="text-xs text-gray-500" id="currentTime"></p>
                    </div>
                    <button onclick="refreshDashboard()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-sync-alt mr-2" id="refreshIcon"></i>Refresh
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="mb-8 fade-in">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Kunjungan Pasien</h2>
            <p class="text-gray-600">Monitoring data harian kunjungan pasien per poli dengan perbandingan hari sebelumnya</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Card: Total Pasien Hari Ini -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Pasien Hari Ini</p>
                        <h3 class="text-4xl font-bold mt-2" id="totalToday">
                            <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <span class="comparison-badge" id="totalComparison">
                        <i class="fas fa-spinner fa-spin mr-1"></i>Loading...
                    </span>
                </div>
            </div>

            <!-- Card: Total Pasien Kemarin -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Total Pasien Kemarin</p>
                        <h3 class="text-4xl font-bold mt-2" id="totalYesterday">
                            <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-user-clock text-2xl"></i>
                    </div>
                </div>
                <div class="text-sm text-purple-100">
                    <i class="far fa-calendar-alt mr-1"></i>
                    <span id="yesterdayDate">-</span>
                </div>
            </div>

            <!-- Card: Poli Tersibuk -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Poli Tersibuk</p>
                        <h3 class="text-2xl font-bold mt-2" id="busiestPoli">
                            <span class="loading-skeleton inline-block w-32 h-8 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                </div>
                <div class="text-sm text-green-100" id="busiestPoliCount">
                    <span class="loading-skeleton inline-block w-24 h-5 rounded"></span>
                </div>
            </div>

            <!-- Card: Selisih -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Selisih</p>
                        <h3 class="text-4xl font-bold mt-2" id="difference">
                            <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-exchange-alt text-2xl"></i>
                    </div>
                </div>
                <div class="text-sm text-orange-100" id="differenceText">
                    Perbandingan dengan kemarin
                </div>
            </div>

        </div>

        <!-- Additional Statistics Cards (Baris 2) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- Card: Pasien Baru vs Kontrol -->
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="mb-4">
                    <p class="text-indigo-100 text-sm font-medium">Pasien Baru vs Kontrol</p>
                    <p class="text-xs text-indigo-200 mt-1">Hari ini</p>
                </div>
                <div class="flex justify-around items-center">
                    <div class="text-center">
                        <p class="text-xs text-indigo-200 mb-1">Pasien Baru</p>
                        <h3 class="text-4xl font-bold" id="pasienBaru">
                            <span class="loading-skeleton inline-block w-12 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="text-4xl text-indigo-200">|</div>
                    <div class="text-center">
                        <p class="text-xs text-indigo-200 mb-1">Kontrol</p>
                        <h3 class="text-4xl font-bold" id="pasienKontrol">
                            <span class="loading-skeleton inline-block w-12 h-10 rounded"></span>
                        </h3>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-indigo-400 text-center text-sm">
                    <i class="fas fa-user-plus mr-1"></i>
                    <span id="jenisKunjunganInfo">Loading...</span>
                </div>
            </div>

            <!-- Card: Total Pasien Bulan Ini -->
            <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-teal-100 text-sm font-medium">Total Bulan Ini</p>
                        <h3 class="text-4xl font-bold mt-2" id="totalMonthly">
                            <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-calendar-month text-2xl"></i>
                    </div>
                </div>
                <div class="text-sm text-teal-100">
                    <i class="far fa-calendar-alt mr-1"></i>
                    <span id="currentMonth">-</span>
                </div>
            </div>

            <!-- Card: Pasien Menunggu -->
            <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-lg p-6 text-white card-hover fade-in">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-amber-100 text-sm font-medium">Pasien Menunggu</p>
                        <h3 class="text-4xl font-bold mt-2" id="waitingPatients">
                            <span class="loading-skeleton inline-block w-20 h-10 rounded"></span>
                        </h3>
                    </div>
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
                <div class="text-sm text-amber-100">
                    <i class="fas fa-hourglass-half mr-1"></i>
                    Status: Menunggu pemeriksaan
                </div>
            </div>

        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <!-- Chart: Perbandingan Per Poli -->
            <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Perbandingan Kunjungan Per Poli</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Hari Ini vs Kemarin</span>
                </div>
                <div class="relative h-80">
                    <canvas id="poliComparisonChart"></canvas>
                </div>
            </div>

            <!-- Chart: Trend Kunjungan -->
            <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Trend Kunjungan Harian</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">7 Hari Terakhir</span>
                </div>
                <div class="relative h-80">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Detail Table Per Poli -->
        <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Detail Kunjungan Per Poli</h3>
                <div class="flex space-x-2">
                    <button onclick="exportToCSV()" class="text-sm text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-file-csv mr-1"></i>Export CSV
                    </button>
                    <button onclick="printTable()" class="text-sm text-gray-600 hover:text-blue-600 transition">
                        <i class="fas fa-print mr-1"></i>Print
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="poliTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Poli</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Hari Ini</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Kemarin</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Selisih</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="poliTableBody">
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-lg mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-gray-500 text-sm">
                <p>&copy; 2025 Rumah Sakit Puri Asih. All rights reserved.</p>
                <p class="mt-1">Dashboard Monitoring Pasien - Muhammad Nur Fadillah</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Global variables
        let poliComparisonChart = null;
        let trendChart = null;
        let dashboardData = null;

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            setInterval(updateDateTime, 1000);
            loadDashboardData();
            
            // Auto refresh setiap 5 menit
            setInterval(loadDashboardData, 300000);
        });

        // Update tanggal dan waktu
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('currentDate').textContent = now.toLocaleDateString('id-ID', options);
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('id-ID');
        }

        // Load semua data dashboard
        async function loadDashboardData() {
            try {
                const response = await fetch('/api/dashboard/data');
                const result = await response.json();
                
                if (result.success) {
                    dashboardData = result.data;
                    updateStatistics(dashboardData.statistics);
                    updatePoliComparison(dashboardData.poli_comparison);
                    updateTrend(dashboardData.trend);
                    updateTable(dashboardData.poli_comparison);
                    updateAdditionalStatistics(dashboardData.additional_statistics);
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }

        // Update statistik cards
        function updateStatistics(data) {
            document.getElementById('totalToday').textContent = data.total_today;
            document.getElementById('totalYesterday').textContent = data.total_yesterday;
            document.getElementById('yesterdayDate').textContent = data.yesterday_date;
            
            // Update comparison badge
            const comparisonBadge = document.getElementById('totalComparison');
            const diff = data.difference;
            const percent = data.percentage_change;
            
            if (diff > 0) {
                comparisonBadge.innerHTML = `<i class="fas fa-arrow-up mr-1"></i>+${diff} (${percent}%) dari kemarin`;
                comparisonBadge.className = 'text-sm font-medium';
            } else if (diff < 0) {
                comparisonBadge.innerHTML = `<i class="fas fa-arrow-down mr-1"></i>${diff} (${percent}%) dari kemarin`;
                comparisonBadge.className = 'text-sm font-medium';
            } else {
                comparisonBadge.innerHTML = '<i class="fas fa-minus mr-1"></i>Sama dengan kemarin';
                comparisonBadge.className = 'text-sm font-medium';
            }
            
            // Update busiest poli
            if (data.busiest_poli) {
                document.getElementById('busiestPoli').textContent = data.busiest_poli.name;
                document.getElementById('busiestPoliCount').textContent = data.busiest_poli.count + ' pasien hari ini';
            }
            
            // Update difference
            const differenceEl = document.getElementById('difference');
            if (diff > 0) {
                differenceEl.textContent = '+' + diff;
            } else {
                differenceEl.textContent = diff;
            }
        }

        // Update statistik tambahan (card baru)
        function updateAdditionalStatistics(data) {
            // Update card pasien baru vs kontrol
            document.getElementById('pasienBaru').textContent = data.pasien_baru;
            document.getElementById('pasienKontrol').textContent = data.pasien_kontrol;
            
            const totalKunjungan = data.pasien_baru + data.pasien_kontrol;
            const percentBaru = totalKunjungan > 0 ? Math.round((data.pasien_baru / totalKunjungan) * 100) : 0;
            document.getElementById('jenisKunjunganInfo').textContent = 
                `${percentBaru}% pasien baru dari total kunjungan`;
            
            // Update card total bulan ini
            document.getElementById('totalMonthly').textContent = data.total_monthly;
            document.getElementById('currentMonth').textContent = data.current_month;
            
            // Update card pasien menunggu
            document.getElementById('waitingPatients').textContent = data.waiting_patients;
        }

        // Update chart perbandingan poli
        function updatePoliComparison(data) {
            const ctx = document.getElementById('poliComparisonChart');
            
            if (poliComparisonChart) {
                poliComparisonChart.destroy();
            }
            
            const labels = data.map(item => item.nama_poli);
            const todayData = data.map(item => item.today);
            const yesterdayData = data.map(item => item.yesterday);
            
            poliComparisonChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Hari Ini',
                            data: todayData,
                            backgroundColor: 'rgba(59, 130, 246, 0.8)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Kemarin',
                            data: yesterdayData,
                            backgroundColor: 'rgba(156, 163, 175, 0.6)',
                            borderColor: 'rgba(156, 163, 175, 1)',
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

        // Update chart trend
        function updateTrend(data) {
            const ctx = document.getElementById('trendChart');
            
            if (trendChart) {
                trendChart.destroy();
            }
            
            const labels = data.map(item => item.date_formatted);
            const counts = data.map(item => item.count);
            
            trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Kunjungan',
                        data: counts,
                        borderColor: 'rgba(34, 197, 94, 1)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'rgba(34, 197, 94, 1)',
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

        // Update table
        function updateTable(data) {
            const tbody = document.getElementById('poliTableBody');
            tbody.innerHTML = '';
            
            data.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition';
                
                // Badge untuk perubahan
                let changeBadge = '';
                if (item.difference > 0) {
                    changeBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-arrow-up mr-1"></i>${item.percentage_change}%
                    </span>`;
                } else if (item.difference < 0) {
                    changeBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        <i class="fas fa-arrow-down mr-1"></i>${item.percentage_change}%
                    </span>`;
                } else {
                    changeBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        <i class="fas fa-minus mr-1"></i>0%
                    </span>`;
                }
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${index + 1}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${item.nama_poli}</div>
                        <div class="text-xs text-gray-500">${item.kode_poli}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-lg font-bold text-blue-600">${item.today}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-lg font-semibold text-gray-600">${item.yesterday}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-lg font-bold ${item.difference > 0 ? 'text-green-600' : item.difference < 0 ? 'text-red-600' : 'text-gray-600'}">
                            ${item.difference > 0 ? '+' : ''}${item.difference}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        ${changeBadge}
                    </td>
                `;
                
                tbody.appendChild(row);
            });
        }

        // Refresh dashboard
        function refreshDashboard() {
            const icon = document.getElementById('refreshIcon');
            icon.classList.add('fa-spin');
            
            loadDashboardData().then(() => {
                setTimeout(() => {
                    icon.classList.remove('fa-spin');
                }, 1000);
            });
        }

        // Export to CSV
        function exportToCSV() {
            if (!dashboardData || !dashboardData.poli_comparison) return;
            
            let csv = 'No,Nama Poli,Kode Poli,Hari Ini,Kemarin,Selisih,Perubahan (%)\n';
            
            dashboardData.poli_comparison.forEach((item, index) => {
                csv += `${index + 1},${item.nama_poli},${item.kode_poli},${item.today},${item.yesterday},${item.difference},${item.percentage_change}\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `dashboard-rs-puri-asih-${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
        }

        // Print table
        function printTable() {
            window.print();
        }
    </script>
    
</body>
</html>

