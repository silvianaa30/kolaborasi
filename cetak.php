<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Mengambil data dari database
$sql = "SELECT * FROM nilai";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Sistem Manajemen Nilai Siswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #800000 0%, #A0522D 50%, #B22222 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.9);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.375rem;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,.2);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,.3);
        }
        .sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 1rem;
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
        }
        .table th {
            border-top: none;
            background-color: #fce4ec;
            color: #ad1457;
            font-weight: 600;
        }
        .print-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #B22222 0%, #A0522D 50%, #800000 100%);
            color: white;
            border-radius: 0.75rem;
        }
        @media print {
            body {
                background-color: white !important;
                margin: 0;
                padding: 0;
            }
            .sidebar, .no-print {
                display: none !important;
            }
            .main-content {
                background-color: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
            .print-header {
                background: white !important;
                color: black !important;
                border-bottom: 2px solid #007bff !important;
                -webkit-print-color-adjust: exact;
            }
            .table {
                border: 1px solid #dee2e6 !important;
            }
            .table th, .table td {
                border: 1px solid #dee2e6 !important;
                padding: 8px !important;
            }
            .table th {
                background-color: #f8f9fa !important;
                color: black !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar p-3">
                <div class="d-flex flex-column">
                    <h5 class="text-white mb-4">
                        <i class="bi bi-mortarboard-fill"></i> Nilai Kita
                    </h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-table"></i> Data Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="cetak.php">
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reset.php">
                                <i class="bi bi-trash"></i> Reset Data
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link" href="logout.php" style="background: linear-gradient(135deg, rgba(255, 105, 180, 0.8) 0%, rgba(255, 20, 147, 0.8) 100%); color: white; border: 1px solid rgba(255, 255, 255, 0.3);">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Cetak Laporan</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="badge bg-primary fs-6">
                                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Header Laporan -->
                <div class="print-header">
                    <h2 class="mb-2"><i class="bi bi-file-earmark-text"></i> Laporan Nilai Siswa</h2>
                    <p class="mb-0">Dikeluarkan pada: <?php echo date('d F Y'); ?></p>
                </div>

                <!-- Tabel Laporan -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $no = 1;
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $no++ . "</td>";
                                            echo "<td>" . $row["nama_siswa"] . "</td>";
                                            echo "<td>" . $row["kelas"] . "</td>";
                                            echo "<td>" . $row["mata_pelajaran"] . "</td>";
                                            echo "<td><span class='badge' style='background-color: #fce4ec; color: #ad1457;'>" . $row["nilai"] . "</span></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada data nilai</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-center mt-4 no-print">
                    <button class="btn btn-primary me-2" onclick="window.print()">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php $conn->close(); ?>
</body>
</html>
