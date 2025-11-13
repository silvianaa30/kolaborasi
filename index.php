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
    <title>Sistem Manajemen Nilai Siswa - Dashboard</title>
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
            background-color: #CD5C5C;
            color: #800000;
            font-weight: 600;
        }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin: 0.125rem;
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
                            <a class="nav-link active" href="index.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-table"></i> Data Nilai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cetak.php">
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
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="badge bg-primary fs-6">
                                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Form Tambah Data -->
                <div class="card mb-4" style="border-left: 4px solid #B22222;">
                    <div class="card-header" style="background: linear-gradient(90deg, #CD5C5C 0%, #B22222 100%); border-bottom: none;">
                        <h5 class="mb-0" style="color: #800000;"><i class="bi bi-plus-circle-fill"></i> Tambah Data Nilai</h5>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #f5f5f5 0%, #CD5C5C 100%);">
                        <form action="add.php" method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_siswa" class="form-label fw-bold" style="color: #800000;">Nama Siswa</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background-color: #CD5C5C; border-color: #B22222;"><i class="bi bi-person-fill" style="color: #800000;"></i></span>
                                        <input type="text" class="form-control" style="border-color: #B22222;" id="nama_siswa" name="nama_siswa" placeholder="Masukkan nama siswa" required>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="kelas" class="form-label fw-bold" style="color: #800000;">Kelas</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background-color: #CD5C5C; border-color: #B22222;"><i class="bi bi-house-door-fill" style="color: #800000;"></i></span>
                                        <input type="text" class="form-control" style="border-color: #B22222;" id="kelas" name="kelas" placeholder="Contoh: 10A" required>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="mata_pelajaran" class="form-label fw-bold" style="color: #800000;">Mata Pelajaran</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background-color: #CD5C5C; border-color: #B22222;"><i class="bi bi-book-fill" style="color: #800000;"></i></span>
                                        <input type="text" class="form-control" style="border-color: #B22222;" id="mata_pelajaran" name="mata_pelajaran" placeholder="Contoh: Matematika" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="nilai" class="form-label fw-bold" style="color: #800000;">Nilai</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background-color: #CD5C5C; border-color: #B22222;"><i class="bi bi-star-fill" style="color: #800000;"></i></span>
                                        <input type="number" class="form-control" style="border-color: #B22222;" id="nilai" name="nilai" min="0" max="100" placeholder="0-100" required>
                                    </div>
                                </div>
                                <div class="col-md-9 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #B22222 0%, #800000 100%); color: white; border: none; box-shadow: 0 4px 8px rgba(178, 34, 34, 0.3);">
                                        <i class="bi bi-plus-lg"></i> Tambah Data
                                    </button>
                                    <small class="text-muted ms-3" style="font-style: italic;">* Semua field wajib diisi</small>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Nilai Siswa -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #CD5C5C; border-bottom: none;">
                        <h5 class="mb-0" style="color: #800000;"><i class="bi bi-table"></i> Data Nilai Siswa</h5>
                        <a href="cetak.php" class="btn" style="background: linear-gradient(135deg, #B22222 0%, #800000 100%); color: white; border: none; box-shadow: 0 2px 4px rgba(178, 34, 34, 0.3);">
                            <i class="bi bi-printer"></i> Cetak Laporan
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <div class="border-bottom p-3" style="background: linear-gradient(90deg, #f5f5f5 0%, #CD5C5C 100%);">
                                    <div class="row align-items-center">
                                        <div class="col-md-1">
                                            <span class="fw-bold" style="color: #800000;"><?php echo $row["No"]; ?></span>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-person-circle me-2" style="color: #800000;"></i>
                                                <span><?php echo $row["nama_siswa"]; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-house-door me-2" style="color: #800000;"></i>
                                                <span><?php echo $row["kelas"]; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-book me-2" style="color: #800000;"></i>
                                                <span><?php echo $row["mata_pelajaran"]; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <span class="badge" style="background-color: #800000; color: white; font-size: 1rem; padding: 0.5rem;">
                                                <?php echo $row["nilai"]; ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="btn-group" role="group">
                                                <a href="edit.php?id=<?php echo $row["No"]; ?>" class="btn btn-sm" style="background-color: #ffc107; color: #000; border: none;">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete.php?id=<?php echo $row["No"]; ?>" class="btn btn-sm" style="background-color: #dc3545; color: white; border: none;" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <p class="text-muted mt-2">Tidak ada data nilai</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php $conn->close(); ?>
</body>
</html>
