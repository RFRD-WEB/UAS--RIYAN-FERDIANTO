<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data profil (asumsi ID profil kamu adalah 1)
$query = mysqli_query($conn, "SELECT * FROM profil WHERE id = 1");
$data = mysqli_fetch_assoc($query);

// Jika tabel profil masih kosong, kita buatkan data default agar tidak error
if (!$data) {
    mysqli_query($conn, "INSERT INTO profil (id, nama, foto, bio) VALUES (1, 'Nama Admin', 'default.png', 'Web Developer')");
    $query = mysqli_query($conn, "SELECT * FROM profil WHERE id = 1");
    $data = mysqli_fetch_assoc($query);
}

$pesan = "";

// Proses ketika tombol simpan diklik
if (isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    
    $nama_foto = $data['foto']; // Pakai foto lama dulu sebagai default

    // Logika Upload Foto Baru jika ada file yang dimasukkan
    if ($_FILES['foto']['error'] === 0) {
        $file_name = $_FILES['foto']['name'];
        $file_tmp = $_FILES['foto']['tmp_name'];
        
        // Ambil ekstensi file (jpg, png, dll)
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        // Bikin nama file baru yang unik biar gak bentrok
        $nama_foto = "profile_" . time() . "." . $ext;
        
        // Tentukan folder tujuan upload (pastikan folder '../uploads/' sudah ada)
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Hapus foto lama dari server jika bukan foto default
        if ($data['foto'] != 'default.png' && file_exists($target_dir . $data['foto'])) {
            unlink($target_dir . $data['foto']);
        }

        // Pindahkan file baru ke folder uploads
        move_uploaded_file($file_tmp, $target_dir . $nama_foto);
    }

    // Update data ke database
    $update = mysqli_query($conn, "UPDATE profil SET nama = '$nama', bio = '$bio', foto = '$nama_foto' WHERE id = 1");

    if ($update) {
        // Update session juga biar nama di header langsung berubah tanpa relogin
        $_SESSION['admin'] = $nama;
        $pesan = "<div class='alert alert-success'>Profil berhasil diperbarui!</div>";
        // Refresh data terbaru
        $query = mysqli_query($conn, "SELECT * FROM profil WHERE id = 1");
        $data = mysqli_fetch_assoc($query);
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal memperbarui profil.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Profil - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #0f172a; color: #fff; font-family: 'Segoe UI', sans-serif; }
        .card-custom { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 15px; }
        .form-control { background: #0f172a; color: #fff; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; }
        .form-control:focus { background: #0f172a; color: #fff; border-color: #7c3aed; box-shadow: none; }
        .profile-img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #7c3aed; }
        .btn-outline-light-custom { color: #fff; border: 1px solid rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px; text-decoration: none; display: inline-block; }
        .btn-outline-light-custom:hover { background: rgba(255,255,255,0.1); color: #fff; }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Navigasi Atas -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="dashboard.php" class="btn-outline-light-custom">
            <i class="fa fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
        <a href="../logout.php" class="btn btn-danger btn-sm px-3" style="border-radius: 8px;">
            <i class="fa fa-sign-out-alt me-2"></i>Logout
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4 shadow-lg">
                <h4 class="fw-bold mb-4 text-center"><i class="fa fa-user-cog me-2 text-primary"></i>Custom Profil Kamu</h4>
                
                <?php echo $pesan; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- Preview Foto Profil Saat Ini -->
                    <div class="text-center mb-4">
                        <?php 
                        $foto_src = ($data['foto'] == 'default.png' || empty($data['foto'])) ? '../uploads/default.png' : '../uploads/' . $data['foto'];
                        ?>
                        <img src="<?php echo $foto_src; ?>" class="profile-img mb-3" alt="Foto Profil">
                        <div>
                            <label class="form-label text-white-50 small">Ganti Foto Profil</label>
                            <input type="file" name="foto" class="form-control form-control-sm">
                        </div>
                    </div>

                    <!-- Input Nama -->
                    <div class="mb-3">
                        <label class="form-label text-white-50">Nama Lengkap / Username Admin</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                    </div>

                    <!-- Input Bio/Keterangan -->
                    <div class="mb-4">
                        <label class="form-label text-white-50">Bio / Bidang Keahlian</label>
                        <input type="text" name="bio" class="form-control" value="<?php echo htmlspecialchars($data['bio']); ?>">
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="submit" name="update_profil" class="btn btn-primary w-100 style-button" style="background: linear-gradient(135deg, #7c3aed, #2563eb); border: none; padding: 12px; border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>