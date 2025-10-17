<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Rumah Sakit Puri Asih - Monitoring data pasien harian dan perbandingan kunjungan poli 2025">
    <meta name="keywords" content="rumah sakit, dashboard, puri asih, monitoring pasien, kunjungan poli 2025">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard RS Puri Asih - Monitoring Pasien 2025</title>
    
    <!-- Font Awesome untuk icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Vue App Mount Point -->
    <div id="app"></div>
</body>
</html>

