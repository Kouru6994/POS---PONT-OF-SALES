<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'functions.php';

// Query untuk mengambil total penjualan per hari
$sql = "
    SELECT
        DATE(tanggal) AS tanggal,
        SUM(total) AS total_penjualan
    FROM penjualan
    GROUP BY DATE(tanggal)
    ORDER BY DATE(tanggal) DESC
";

$data = mysqli_query($conn, $sql);

// Menyiapkan data untuk Chart.js
$chartData = [];
while ($row = mysqli_fetch_assoc($data)) {
    $chartData[] = [
        'tanggal' => $row['tanggal'],
        'total' => $row['total_penjualan']
    ];
}

// Menghitung statistik
$totalPenjualan = 0;
$periodePenjualan = count($chartData);
$rataRataPenjualan = 0;

if ($periodePenjualan > 0) {
    foreach ($chartData as $item) {
        $totalPenjualan += $item['total'];
    }
    $rataRataPenjualan = $totalPenjualan / $periodePenjualan;
}

// Format angka ke mata uang Indonesia
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Penjualan</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bs-primary-rgb: 109, 76, 65;
            --bs-primary-bg-subtle: rgba(109, 76, 65, 0.1);
            --bs-secondary-rgb: 161, 136, 127;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', var(--bs-font-sans-serif);
        }
        
        .navbar-coffee {
            --bs-navbar-color: rgba(255, 255, 255, 0.85);
            --bs-navbar-hover-color: #fff;
            --bs-navbar-active-color: #fff;
            background-color: #5D4037;
        }
        
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(var(--bs-primary-rgb), 0.075);
            transition: all 0.3s ease;
        }
        
        .card-stats {
            border-left: 4px solid rgb(var(--bs-primary-rgb));
            height: 100%;
        }
        
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(var(--bs-primary-rgb), 0.15);
        }
        
        .text-primary {
            color: rgb(var(--bs-primary-rgb)) !important;
        }
        
        .bg-primary-subtle {
            background-color: var(--bs-primary-bg-subtle) !important;
        }
        
        .btn-coffee {
            --bs-btn-color: #fff;
            --bs-btn-bg: #6D4C41;
            --bs-btn-border-color: #6D4C41;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #5D4037;
            --bs-btn-hover-border-color: #5D4037;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #4E342E;
            --bs-btn-active-border-color: #4E342E;
        }
        
        .stats-value {
            font-size: calc(1.325rem + 0.9vw);
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .stats-label {
            color: rgb(var(--bs-secondary-rgb));
            font-weight: 500;
        }
        
        .chart-container {
            border-radius: 0.75rem;
            border-top: 4px solid rgb(var(--bs-primary-rgb));
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-coffee shadow-sm sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="fw-bold">CHART</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-coffee" href="index.php">
                            <i class="fas fa-arrow-left me-2"></i>KEMBALI
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-primary-subtle rounded-3 p-4 mb-4">
                    <h1 class="text-center fw-bold mb-0 text-primary">Statistik Penjualan</h1>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card card-stats h-100">
                    <div class="card-body p-4 text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle p-3 rounded-circle mb-3">
                            <i class="fas fa-chart-line fa-2x text-primary"></i>
                        </div>
                        <div class="stats-value text-primary"><?php echo formatRupiah($totalPenjualan); ?></div>
                        <p class="stats-label mb-0">Total Penjualan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats h-100">
                    <div class="card-body p-4 text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle p-3 rounded-circle mb-3">
                            <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                        </div>
                        <div class="stats-value text-primary"><?php echo $periodePenjualan; ?></div>
                        <p class="stats-label mb-0">Periode (Hari)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats h-100">
                    <div class="card-body p-4 text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle p-3 rounded-circle mb-3">
                            <i class="fas fa-arrow-trend-up fa-2x text-primary"></i>
                        </div>
                        <div class="stats-value text-primary"><?php echo formatRupiah($rataRataPenjualan); ?></div>
                        <p class="stats-label mb-0">Rata-rata per Hari</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card chart-container">
                    <div class="card-header bg-white border-0 py-3">
                        <h4 class="text-primary fw-bold mb-0 text-center">Grafik Penjualan Harian</h4>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 bg-primary-subtle mt-5">
        <div class="container">
            <div class="text-center text-primary">
                <p class="mb-0 fw-medium">&copy; <?php echo date('Y'); ?> Dashboard Penjualan</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const chartData = <?php echo json_encode($chartData); ?>;
        
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.map(item => {
                    const date = new Date(item.tanggal);
                    return date.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short'
                    });
                }),
                datasets: [{
                    label: 'Total Penjualan',
                    data: chartData.map(item => item.total),
                    backgroundColor: 'rgba(109, 76, 65, 0.15)',
                    borderColor: '#6D4C41',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#5D4037',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        backgroundColor: 'rgba(93, 64, 55, 0.8)',
                        titleFont: {
                            family: "'Poppins', sans-serif",
                            size: 14,
                            weight: '600'
                        },
                        bodyFont: {
                            family: "'Poppins', sans-serif",
                            size: 13
                        },
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const value = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR'
                                }).format(context.raw);
                                return 'Penjualan: ' + value;
                            }
                        }
                    },
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                family: "'Poppins', sans-serif",
                                weight: '500',
                                size: 13
                            },
                            color: '#5D4037',
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(109, 76, 65, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    maximumFractionDigits: 0
                                }).format(value);
                            },
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 12
                            },
                            color: '#5D4037'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 12
                            },
                            color: '#5D4037'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>