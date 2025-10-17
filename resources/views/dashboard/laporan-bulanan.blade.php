<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Laporan Bulanan Kunjungan Pasien RS Puri Asih">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Bulanan - RS Puri Asih</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Medical Blue Palette - Clean & Professional */
            --primary-blue: #0284c7;
            --primary-dark: #0c4a6e;
            --primary-light: #38bdf8;
            --accent-blue: #0ea5e9;
            --secondary-blue: #075985;
            --light-blue: #e0f2fe;
            --bg-primary: #f0f9ff;
            --bg-secondary: #ffffff;
            --text-primary: #0c4a6e;
            --text-secondary: #64748b;
            --border-color: #bae6fd;
            --success: #0891b2;
            --info: #06b6d4;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(186, 230, 253, 0.3);
            box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.05);
        }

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

        @media print {
            .no-print { display: none !important; }
            body { 
                print-color-adjust: exact; 
                -webkit-print-color-adjust: exact; 
                background: white !important;
            }
            .glass-effect {
                background: white !important;
                backdrop-filter: none !important;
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

        /* Table hover */
        .table-modern tbody tr:hover {
            background-color: #f0f9ff;
        }
    </style>
</head>
<body>
    
    <!-- Navigation -->
    <nav class="glass-effect shadow-lg sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-4 gap-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-sky-700 hover:text-sky-900 font-semibold bg-sky-50 hover:bg-sky-100 border border-sky-200 px-4 py-2 rounded-xl transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <div class="border-l border-sky-300 h-8"></div>
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <!-- Logo Image (Responsive & Optimized) -->
                        <div class="flex-shrink-0 bg-white rounded-lg sm:rounded-xl p-1 sm:p-1.5 shadow-sm border border-sky-100">
                            <img src="{{ asset('images/puri-asih.jpeg') }}" 
                                 alt="Logo RS Puri Asih" 
                                 class="h-8 w-8 sm:h-10 sm:w-10 object-cover rounded-md sm:rounded-lg"
                                 loading="eager"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <!-- Fallback jika logo tidak ada -->
                            <div class="hidden bg-gradient-to-br from-sky-600 to-sky-800 p-2 sm:p-2.5 rounded-lg h-8 w-8 sm:h-10 sm:w-10 items-center justify-center">
                                <i class="fas fa-hospital-alt text-white text-sm sm:text-base"></i>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-base sm:text-lg font-bold text-sky-900">
                                RS Puri Asih
                            </h1>
                            <p class="text-xs text-sky-700 font-semibold">Laporan Bulanan 2025</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <!-- Bulan Selector -->
                    <select id="monthSelect" class="px-3 py-2 text-sm font-semibold border-2 border-sky-200 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 bg-white text-sky-900 transition-all">
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10" selected>Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                    
                    <!-- Tahun Selector -->
                    <select id="yearSelect" class="px-3 py-2 text-sm font-semibold border-2 border-sky-200 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 bg-white text-sky-900 transition-all">
                        <option value="2024">2024</option>
                        <option value="2025" selected>2025</option>
                        <option value="2026">2026</option>
                    </select>
                    
                    <button onclick="window.print()" class="bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md hover:shadow-lg transition-all duration-300">
                        <i class="fas fa-print mr-2"></i><span class="hidden sm:inline">Print</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-sky-700 via-sky-600 to-cyan-600 rounded-2xl shadow-2xl p-6 sm:p-8 lg:p-10 mb-8 text-white fade-in relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-white opacity-5 rounded-full -ml-10 -mb-10"></div>
            <div class="relative z-10">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-2">Laporan Kunjungan Pasien</h2>
                <p class="text-sky-100 text-base sm:text-lg font-semibold" id="periodeLaporan">Bulan Oktober 2025</p>
            </div>
        </div>

        <!-- Summary Cards - 2 kolom compact di mobile -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            
            <!-- Total Kunjungan -->
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 fade-in hover:shadow-2xl transition-all duration-300">
                <div class="mb-2 sm:mb-3">
                    <div class="bg-gradient-to-br from-sky-600 to-sky-700 p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-users text-white text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-sky-900 leading-tight">Total Kunjungan</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sky-900 mb-1" id="totalKunjungan">-</h3>
                <span class="text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-200 px-2 py-0.5 rounded-full inline-block">Bulan Ini</span>
            </div>

            <!-- Rata-rata Harian -->
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 fade-in hover:shadow-2xl transition-all duration-300">
                <div class="mb-2 sm:mb-3">
                    <div class="bg-gradient-to-br from-cyan-600 to-cyan-700 p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-chart-line text-white text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-sky-900 leading-tight">Rata-rata Harian</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sky-900 mb-1" id="rataRata">-</h3>
                <span class="text-xs font-semibold text-cyan-700 bg-cyan-50 border border-cyan-200 px-2 py-0.5 rounded-full inline-block">Per Hari</span>
            </div>

            <!-- Pasien Baru -->
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 fade-in hover:shadow-2xl transition-all duration-300">
                <div class="mb-2 sm:mb-3">
                    <div class="bg-gradient-to-br from-sky-500 to-sky-600 p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-user-plus text-white text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-sky-900 leading-tight">Pasien Baru</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sky-900 mb-1" id="pasienBaru">-</h3>
                <span class="text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-200 px-2 py-0.5 rounded-full inline-block">Baru</span>
            </div>

            <!-- Pasien Kontrol -->
            <div class="glass-effect rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 fade-in hover:shadow-2xl transition-all duration-300">
                <div class="mb-2 sm:mb-3">
                    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-2 sm:p-2.5 rounded-lg sm:rounded-xl shadow-md mb-2">
                        <i class="fas fa-clipboard-check text-white text-base sm:text-lg lg:text-xl"></i>
                    </div>
                    <p class="text-xs font-bold text-sky-900 leading-tight">Pasien Kontrol</p>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sky-900 mb-1" id="pasienKontrol">-</h3>
                <span class="text-xs font-semibold text-cyan-700 bg-cyan-50 border border-cyan-200 px-2 py-0.5 rounded-full inline-block">Kontrol</span>
            </div>

        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 mb-8">
            
            <!-- Chart Trend Harian -->
            <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 fade-in">
                <h3 class="text-lg sm:text-xl font-bold text-sky-900 mb-6">Trend Kunjungan Harian</h3>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <!-- Chart Per Poli -->
            <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 fade-in">
                <h3 class="text-lg sm:text-xl font-bold text-sky-900 mb-6">Kunjungan Per Poli</h3>
                <div class="relative h-64 sm:h-72 lg:h-80">
                    <canvas id="poliChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Tabel Laporan Harian -->
        <div class="glass-effect rounded-2xl shadow-xl p-5 sm:p-6 lg:p-7 mb-8 fade-in">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
                <h3 class="text-lg sm:text-xl font-bold text-sky-900">Laporan Harian Detail</h3>
                <div class="flex flex-wrap gap-2 no-print">
                    <button onclick="exportToCSV()" class="text-xs sm:text-sm font-semibold text-sky-700 hover:text-sky-900 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-2 rounded-lg transition-all">
                        <i class="fas fa-file-csv mr-1"></i><span class="hidden sm:inline">Export Laporan Harian</span><span class="sm:hidden">CSV</span>
                    </button>
                    <button onclick="exportDataPasien()" class="text-xs sm:text-sm font-semibold bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 text-white px-3 sm:px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all">
                        <i class="fas fa-download mr-1" id="exportIcon"></i><span id="exportText" class="hidden sm:inline">Export Data Pasien</span><span class="sm:hidden">Data</span>
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto -mx-5 sm:mx-0 sm:rounded-xl">
                <table class="min-w-full divide-y divide-sky-200 table-modern" id="laporanTable">
                    <thead class="bg-gradient-to-r from-sky-50 to-sky-100">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-bold text-sky-900 uppercase">No</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-bold text-sky-900 uppercase">Tanggal</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs font-bold text-sky-900 uppercase">Hari</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-center text-xs font-bold text-sky-900 uppercase">Jumlah Pasien</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-sky-100" id="laporanTableBody">
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sky-700">
                                <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl mb-3 text-sky-600"></i>
                                <p class="text-sm sm:text-base font-medium">Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-gradient-to-r from-sky-50 to-sky-100">
                        <tr class="font-bold">
                            <td colspan="3" class="px-4 sm:px-6 py-3 sm:py-4 text-right text-sky-900 text-sm sm:text-base">TOTAL BULAN INI:</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sky-700 text-base sm:text-lg font-black" id="totalFooter">-</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Statistik Tambahan - 2 kolom compact di mobile -->
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            
            <!-- Hari Tersibuk -->
            <div class="bg-gradient-to-br from-cyan-600 to-cyan-700 rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white fade-in relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 sm:w-32 h-24 sm:h-32 bg-white opacity-10 rounded-full -mr-10 -mt-10"></div>
                <div class="relative z-10">
                    <h3 class="text-xs sm:text-sm lg:text-base font-bold mb-2 sm:mb-3">
                        <i class="fas fa-arrow-up mr-1"></i>Tersibuk
                    </h3>
                    <div id="hariTersibuk">
                        <p class="text-xl sm:text-2xl lg:text-3xl font-black mb-1 sm:mb-2">-</p>
                        <p class="text-cyan-100 text-xs font-semibold">- pasien</p>
                    </div>
                </div>
            </div>

            <!-- Hari Tersepi -->
            <div class="bg-gradient-to-br from-sky-600 to-sky-700 rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-3 sm:p-5 lg:p-6 text-white fade-in relative overflow-hidden">
                <div class="absolute bottom-0 left-0 w-24 sm:w-32 h-24 sm:h-32 bg-white opacity-10 rounded-full -ml-10 -mb-10"></div>
                <div class="relative z-10">
                    <h3 class="text-xs sm:text-sm lg:text-base font-bold mb-2 sm:mb-3">
                        <i class="fas fa-arrow-down mr-1"></i>Tersepi
                    </h3>
                    <div id="hariTersepi">
                        <p class="text-xl sm:text-2xl lg:text-3xl font-black mb-1 sm:mb-2">-</p>
                        <p class="text-sky-100 text-xs font-semibold">- pasien</p>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="glass-effect shadow-lg mt-12 sm:mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="text-center text-sky-700 text-xs sm:text-sm">
                <p class="font-semibold">&copy; 2025 Rumah Sakit Puri Asih. All rights reserved.</p>
                <p class="mt-2 text-sky-600 font-medium">Laporan Bulanan - Dashboard Monitoring Pasien</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        let trendChart = null;
        let poliChart = null;
        let laporanData = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadLaporanBulanan();
            
            // Event listeners selector bulan/tahun
            document.getElementById('monthSelect').addEventListener('change', loadLaporanBulanan);
            document.getElementById('yearSelect').addEventListener('change', loadLaporanBulanan);
        });

        // Load data laporan bulanan (OPTIMIZED - hanya load summary)
        async function loadLaporanBulanan() {
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            
            try {
                // Hanya load laporan harian dan summary (CEPAT!)
                const response = await fetch(`/api/dashboard/laporan-bulanan?month=${month}&year=${year}`);
                const result = await response.json();
                
                if (result.success) {
                    laporanData = result.data;
                    updateSummary(result.data);
                    updateCharts(result.data);
                    updateTable(result.data.laporan_harian);
                }
            } catch (error) {
                console.error('Error loading laporan:', error);
            }
        }

        // Update summary cards
        function updateSummary(data) {
            document.getElementById('periodeLaporan').textContent = 'Bulan ' + data.periode.bulan_tahun;
            document.getElementById('totalKunjungan').textContent = data.summary.total_kunjungan.toLocaleString();
            document.getElementById('rataRata').textContent = data.summary.rata_rata_harian.toLocaleString();
            document.getElementById('pasienBaru').textContent = data.summary.pasien_baru.toLocaleString();
            document.getElementById('pasienKontrol').textContent = data.summary.pasien_kontrol.toLocaleString();
            
            // Hari tersibuk & tersepi
            const tersibuk = data.summary.hari_tersibuk;
            const tersepi = data.summary.hari_tersepi;
            
            document.getElementById('hariTersibuk').innerHTML = `
                <p class="text-3xl font-bold mb-2">${tersibuk.tanggal_formatted}</p>
                <p class="text-green-100 text-sm">${tersibuk.jumlah} pasien - ${tersibuk.hari}</p>
            `;
            
            document.getElementById('hariTersepi').innerHTML = `
                <p class="text-3xl font-bold mb-2">${tersepi.tanggal_formatted}</p>
                <p class="text-blue-100 text-sm">${tersepi.jumlah} pasien - ${tersepi.hari}</p>
            `;
        }

        // Update charts
        function updateCharts(data) {
            // Trend Chart
            const trendCtx = document.getElementById('trendChart');
            if (trendChart) trendChart.destroy();
            
            const labels = data.laporan_harian.map(item => item.tanggal_formatted.substring(0, 6));
            const values = data.laporan_harian.map(item => item.jumlah);
            
            trendChart = new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Pasien',
                        data: values,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Total: ' + context.parsed.y + ' pasien';
                                }
                            }
                        }
                    }
                }
            });

            // Poli Chart
            const poliCtx = document.getElementById('poliChart');
            if (poliChart) poliChart.destroy();
            
            const poliLabels = data.laporan_per_poli.map(item => item.nama_poli);
            const poliValues = data.laporan_per_poli.map(item => item.total);
            
            poliChart = new Chart(poliCtx, {
                type: 'bar',
                data: {
                    labels: poliLabels,
                    datasets: [{
                        label: 'Total Kunjungan',
                        data: poliValues,
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(249, 115, 22, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(236, 72, 153, 0.8)',
                            'rgba(20, 184, 166, 0.8)',
                            'rgba(99, 102, 241, 0.8)',
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    }
                }
            });
        }

        // Update table
        function updateTable(data) {
            const tbody = document.getElementById('laporanTableBody');
            tbody.innerHTML = '';
            
            let total = 0;
            
            data.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-sky-50 transition-all duration-200';
                
                row.innerHTML = `
                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-sky-900">${index + 1}</td>
                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-bold text-sky-900">${item.tanggal_formatted}</td>
                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-medium text-sky-700">${item.hari}</td>
                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-center">
                        <span class="text-base sm:text-lg font-black ${item.jumlah > 100 ? 'text-cyan-600' : 'text-sky-700'}">
                            ${item.jumlah}
                        </span>
                    </td>
                `;
                
                tbody.appendChild(row);
                total += item.jumlah;
            });
            
            document.getElementById('totalFooter').textContent = total.toLocaleString() + ' pasien';
        }

        // Export laporan harian ke CSV (default)
        function exportToCSV() {
            if (!laporanData) return;
            
            // Build CSV dengan format tabel yang terstruktur
            let csv = '';
            
            // Header/Title
            csv += 'LAPORAN KUNJUNGAN PASIEN BULANAN\n';
            csv += 'RUMAH SAKIT PURI ASIH\n';
            csv += `Periode: ${laporanData.periode.bulan_tahun}\n`;
            csv += `Tanggal Export: ${new Date().toLocaleDateString('id-ID', {day: '2-digit', month: 'long', year: 'numeric'})}\n`;
            csv += '\n';
            
            // Summary Ringkasan
            csv += '========================================\n';
            csv += 'RINGKASAN KUNJUNGAN\n';
            csv += '========================================\n';
            csv += `Total Kunjungan Bulan Ini,${laporanData.summary.total_kunjungan}\n`;
            csv += `Rata-rata Kunjungan per Hari,${laporanData.summary.rata_rata_harian}\n`;
            csv += `Pasien Baru,${laporanData.summary.pasien_baru}\n`;
            csv += `Pasien Kontrol,${laporanData.summary.pasien_kontrol}\n`;
            csv += `Hari Tersibuk,"${laporanData.summary.hari_tersibuk.tanggal_formatted}",${laporanData.summary.hari_tersibuk.jumlah} pasien\n`;
            csv += `Hari Tersepi,"${laporanData.summary.hari_tersepi.tanggal_formatted}",${laporanData.summary.hari_tersepi.jumlah} pasien\n`;
            csv += '\n';
            
            // Tabel Data Harian
            csv += '========================================\n';
            csv += 'DATA KUNJUNGAN HARIAN\n';
            csv += '========================================\n';
            csv += 'No,Tanggal,Hari,Jumlah Pasien,Keterangan\n';
            
            let totalKunjungan = 0;
            const avgDaily = laporanData.summary.rata_rata_harian;
            
            laporanData.laporan_harian.forEach((item, index) => {
                totalKunjungan += item.jumlah;
                
                // Keterangan berdasarkan perbandingan dengan rata-rata
                let keterangan = '';
                if (item.jumlah > avgDaily * 1.2) {
                    keterangan = 'Sangat Sibuk';
                } else if (item.jumlah > avgDaily) {
                    keterangan = 'Di atas rata-rata';
                } else if (item.jumlah === 0) {
                    keterangan = 'Tidak ada kunjungan';
                } else if (item.jumlah < avgDaily * 0.5) {
                    keterangan = 'Sangat Sepi';
                } else {
                    keterangan = 'Normal';
                }
                
                csv += `${index + 1},"${item.tanggal_formatted}","${item.hari}",${item.jumlah},"${keterangan}"\n`;
            });
            
            // Total Harian
            csv += `,,TOTAL,${totalKunjungan},\n`;
            csv += '\n';
            
            // Tabel Data Per Poli
            csv += '========================================\n';
            csv += 'DATA KUNJUNGAN PER POLI\n';
            csv += '========================================\n';
            csv += 'No,Nama Poli,Total Pasien,Persentase (%),Rata-rata per Hari\n';
            
            laporanData.laporan_per_poli.forEach((item, index) => {
                const percentage = (item.total / laporanData.summary.total_kunjungan * 100).toFixed(2);
                const avgPerDay = (item.total / laporanData.periode.jumlah_hari).toFixed(1);
                
                csv += `${index + 1},"${item.nama_poli}",${item.total},${percentage}%,${avgPerDay}\n`;
            });
            
            // Total Per Poli
            csv += `,TOTAL,${laporanData.summary.total_kunjungan},,\n`;
            csv += '\n';
            
            // Analisis Trend
            csv += '========================================\n';
            csv += 'ANALISIS TREND\n';
            csv += '========================================\n';
            
            // Hitung trend (minggu pertama vs terakhir)
            const firstWeek = laporanData.laporan_harian.slice(0, 7);
            const lastWeek = laporanData.laporan_harian.slice(-7);
            const avgFirstWeek = firstWeek.reduce((sum, item) => sum + item.jumlah, 0) / 7;
            const avgLastWeek = lastWeek.reduce((sum, item) => sum + item.jumlah, 0) / 7;
            const trendPercentage = ((avgLastWeek - avgFirstWeek) / avgFirstWeek * 100).toFixed(2);
            const trendStatus = trendPercentage > 0 ? 'Meningkat' : trendPercentage < 0 ? 'Menurun' : 'Stabil';
            
            csv += `Rata-rata Minggu Pertama,${avgFirstWeek.toFixed(1)}\n`;
            csv += `Rata-rata Minggu Terakhir,${avgLastWeek.toFixed(1)}\n`;
            csv += `Perubahan,${trendPercentage}%\n`;
            csv += `Status Trend,${trendStatus}\n`;
            csv += '\n';
            
            // Footer
            csv += '========================================\n';
            csv += 'Catatan:\n';
            csv += '- Data diambil dari sistem Dashboard RS Puri Asih\n';
            csv += `- Dicetak pada: ${new Date().toISOString()}\n`;
            csv += '========================================\n';
            
            // Download
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `laporan-bulanan-${laporanData.periode.bulan_tahun.replace(' ', '-')}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        // Export Data Pasien Bulanan - OPTIMIZED (Direct Download dari Server)
        function exportDataPasien() {
            const month = document.getElementById('monthSelect').value;
            const year = document.getElementById('yearSelect').value;
            const monthSelect = document.getElementById('monthSelect');
            const bulanNama = monthSelect.options[monthSelect.selectedIndex].text;
            
            // Show loading state
            const exportBtn = document.getElementById('exportText');
            const exportIcon = document.getElementById('exportIcon');
            const originalText = exportBtn.textContent;
            
            exportBtn.textContent = 'Mengunduh...';
            exportIcon.className = 'fas fa-spinner fa-spin mr-1';
            
            // Direct download dari server (lebih cepat!)
            const url = `/api/dashboard/export-pasien-bulanan?month=${month}&year=${year}`;
            
            // Create hidden link and trigger download
            const a = document.createElement('a');
            a.href = url;
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();
            
            // Reset button state after delay
            setTimeout(() => {
                exportBtn.textContent = originalText;
                exportIcon.className = 'fas fa-download mr-1';
                
                // Show success message
                alert(`✅ Data pasien ${bulanNama} ${year} berhasil diunduh!`);
            }, 1500);
        }
    </script>
    
</body>
</html>
