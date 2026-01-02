<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'functions.php';
$sql = 'SELECT * FROM penjualan';
$data = mysqli_query($conn, $sql);
$total = 0;
while ($value = mysqli_fetch_assoc($data)) {
    $total += $value['total'];
}

$jumlah_per_halaman = 10;
$jumlah_data = mysqli_num_rows($data);
$banyaknya_halaman = ceil($jumlah_data / $jumlah_per_halaman);
$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 1;
$hasil_halaman_pertama = ($halaman - 1) * $jumlah_per_halaman;
$sql = 'SELECT * FROM penjualan ORDER BY tanggal DESC LIMIT ' . $hasil_halaman_pertama . ',' . $jumlah_per_halaman;
$data2 = mysqli_query($conn, $sql);
$no = $hasil_halaman_pertama * ($halaman - 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report | Coffee Shop</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="icon" href="img/kopi.png">
    <style>
        :root {
            --primary-color: #4A3933;
            --secondary-color: #8B7355;
            --accent-color: #C4A484;
            --success-color: #2ECC71;
            --danger-color: #E74C3C;
            --background-color: #F5F5F5;
            --text-color: #333333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: var(--primary-color);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-brand img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid white;
            transition: transform 0.3s ease;
        }

        .action-buttons .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0 0.5rem;
        }

        .action-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            background: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            padding: 1rem;
            font-size: 0.9rem;
            border: none;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            color: var(--text-color);
            border-color: #eee;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(196, 164, 132, 0.1);
        }

        .price-column {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .btn-delete {
            background-color: var(--danger-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background-color: #c0392b;
            transform: rotate(90deg);
        }

        .pagination {
            margin-top: 2rem;
            gap: 0.5rem;
        }

        .page-link {
            color: var(--primary-color);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            border: none;
        }

        .page-link:hover, .page-link.active {
            background-color: var(--accent-color);
            color: white;
        }

        .total-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            text-align: center;
            margin-bottom: 2rem;
        }

        .total-card h4 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .modal-body {
            padding: 2rem;
            text-align: center;
        }

        .modal-footer {
            border: none;
            padding: 1rem 2rem;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .action-buttons .btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }

            .table {
                font-size: 0.9rem;
            }

            .total-amount {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/boss.png" alt="Logo">
                Laporan
            </a>
            <div class="action-buttons ms-auto">
                <a href="generate_pdf.php" target="_blank" class="btn btn-success">
                    <i class="fas fa-file-pdf"></i>
                    Export PDF
                </a>
                <a href="Diagram.php" target="_blank" class="btn btn-danger">
                    <i class="fas fa-chart-bar"></i>
                    View Chart
                </a>
                <a href="index.php" class="btn btn-light">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="total-card mb-4">
            <h4>Total Sales Revenue</h4>
            <div class="total-amount">
                Rp <?= number_format($total, 0, ',', '.') ?>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($value = mysqli_fetch_assoc($data2)) {
                            $no++;
                        ?>
                            <tr>
                                <td><?= $no; ?></td>
                                <td><?= date('d M Y H:i:s', strtotime($value['tanggal'])) ?></td>
                                <td><?= $value['nama'] ?></td>
                                <td><?= $value['jumlah'] ?></td>
                                <td class="price-column">Rp <?= number_format($value['harga'], 0, ',', '.') ?></td>
                                <td class="price-column">Rp <?= number_format($value['total'], 0, ',', '.') ?></td>
                                <td>
                                    <button type="button" class="btn btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $value['ID'] ?>">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal<?= $value['ID'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Deletion</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <i class="fas fa-exclamation-triangle text-warning mb-3" style="font-size: 3rem;"></i>
                                                    <p class="mb-0">Are you sure you want to delete this sales record?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <a href="functions.php?delete=hapus&id=<?= $value['ID']; ?>" class="btn btn-danger">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php
                $halamanAktif = $_GET['halaman'] ?? 1;
                for ($halaman = 1; $halaman <= $banyaknya_halaman; $halaman++) {
                    $active = ($halaman == $halamanAktif  ?? 1) ? 'active' : '';
                    echo '<li class="page-item">
                            <a class="page-link ' . $active . '" href="penjualan.php?halaman=' . $halaman . '">' . $halaman . '</a>
                          </li>';
                }
                ?>
            </ul>
        </nav>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>