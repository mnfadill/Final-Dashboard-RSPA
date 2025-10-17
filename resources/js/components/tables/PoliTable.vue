<template>
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 fade-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 space-y-3 sm:space-y-0">
            <h3 class="text-lg sm:text-xl font-bold text-gray-900">Detail Kunjungan Per Poli</h3>
            <div class="flex space-x-2">
                <button 
                    @click="exportToCSV"
                    class="text-xs sm:text-sm text-gray-600 hover:text-blue-600 transition px-3 py-2 rounded-lg hover:bg-blue-50"
                >
                    <i class="fas fa-file-csv mr-1"></i>Export CSV
                </button>
                <button 
                    @click="printTable"
                    class="text-xs sm:text-sm text-gray-600 hover:text-blue-600 transition px-3 py-2 rounded-lg hover:bg-blue-50"
                >
                    <i class="fas fa-print mr-1"></i>Print
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Poli</th>
                        <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Hari Ini</th>
                        <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Minggu Lalu</th>
                        <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Selisih</th>
                        <th class="px-4 sm:px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Perubahan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr 
                        v-for="(item, index) in poliData" 
                        :key="item.kode_poli"
                        class="hover:bg-gray-50 transition"
                    >
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ index + 1 }}</td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ item.nama_poli }}</div>
                            <div class="text-xs text-gray-500">{{ item.kode_poli }}</div>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-base sm:text-lg font-bold text-blue-600">{{ item.today }}</span>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-base sm:text-lg font-semibold text-gray-600">{{ item.last_week }}</span>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                            <span 
                                class="text-base sm:text-lg font-bold"
                                :class="{
                                    'text-green-600': item.difference > 0,
                                    'text-red-600': item.difference < 0,
                                    'text-gray-600': item.difference === 0,
                                }"
                            >
                                {{ item.difference > 0 ? '+' : '' }}{{ item.difference }}
                            </span>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-center">
                            <span 
                                v-if="item.difference > 0"
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"
                            >
                                <i class="fas fa-arrow-up mr-1"></i>{{ item.percentage_change }}%
                            </span>
                            <span 
                                v-else-if="item.difference < 0"
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"
                            >
                                <i class="fas fa-arrow-down mr-1"></i>{{ item.percentage_change }}%
                            </span>
                            <span 
                                v-else
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
                            >
                                <i class="fas fa-minus mr-1"></i>0%
                            </span>
                        </td>
                    </tr>
                    <tr v-if="poliData.length === 0">
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 block"></i>
                            <p>Tidak ada data</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    poliData: {
        type: Array,
        default: () => [],
    },
});

const exportToCSV = async () => {
    try {
        // Fetch complete data dari API
        const response = await window.axios.get('/api/dashboard/export-csv');
        
        if (response.data.success) {
            const data = response.data.data;
            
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
                const percentage = totalMonthly > 0 ? ((item.total_monthly / data.summary.total_monthly) * 100).toFixed(2) : 0;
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
};

const printTable = () => {
    window.print();
};
</script>

<style scoped>
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media print {
    button {
        display: none;
    }
}
</style>

