<?php
session_start();
require_once 'koneksi.php';

// --- PROSES LIKE FOTO ---
if (isset($_GET['like_foto'])) {
    $foto_id = $_GET['like_foto'];
    if (isset($_SESSION['user_id'])) {
        // Cek apakah user sudah like foto ini
        $sql_check = "SELECT * FROM likes_foto WHERE foto_id = '$foto_id' AND user_id = '" . $_SESSION['user_id'] . "'";
        $result_check = mysqli_query($koneksi, $sql_check);

        if (mysqli_num_rows($result_check) > 0) {
            // Jika sudah like, maka unlike (hapus)
            $sql_unlike = "DELETE FROM likes_foto WHERE foto_id = '$foto_id' AND user_id = '" . $_SESSION['user_id'] . "'";
            mysqli_query($koneksi, $sql_unlike);
        } else {
            // Jika belum like, maka like (tambah)
            $sql_like = "INSERT INTO likes_foto (foto_id, user_id) VALUES ('$foto_id', '" . $_SESSION['user_id'] . "')";
            mysqli_query($koneksi, $sql_like);
        }
    }
    header("Location: index.php");
    exit();
}

// --- PROSES HAPUS FOTO ---
if (isset($_GET['delete_foto'])) {
    $foto_id = $_GET['delete_foto'];
    $sql_foto = "SELECT * FROM fotos WHERE id = '$foto_id'";
    $result_foto = mysqli_query($koneksi, $sql_foto);
    $foto = mysqli_fetch_assoc($result_foto);

    // Cek izin: admin atau pemilik foto
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin' || (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $foto['user_id'])) {
        unlink('uploads/' . $foto['lokasi_file']); // Hapus file fisik
        $sql_delete = "DELETE FROM fotos WHERE id = '$foto_id'";
        mysqli_query($koneksi, $sql_delete);
        $_SESSION['success'] = "Foto berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Anda tidak punya izin.";
    }
    header("Location: index.php");
    exit();
}

// AMBIL SEMUA FOTO DARI DATABASE
 $sql = "SELECT f.*, u.username, a.nama_album FROM fotos f 
        JOIN users u ON f.user_id = u.id 
        LEFT JOIN albums a ON f.album_id = a.id 
        ORDER BY f.id DESC";
 $result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gallery</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<!-- NAVBAR LENGKAP -->
<div class="navbar">
    <div><a href="index.php">MyGallery</a></div>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="upload.php">Upload Foto</a>
            <a href="my_albums.php">Album Saya</a>
            <a href="favorites.php">Liked</a>
            <a href="upload_album.php">tambah album</a>
            <span>Halo, <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

    <div class="container">
        <?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
        <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>

        <div class="gallery-container">
            <?php while ($foto = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <img src="uploads/<?php echo $foto['lokasi_file']; ?>" alt="<?php echo $foto['judul_foto']; ?>" class="card-image">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $foto['judul_foto']; ?></h5>
                        
                        <!-- Tampilkan nama album jika ada -->
                        <?php if ($foto['nama_album']): ?>
                            <p class="card-text">Album: <a href="album_detail.php?id=<?php echo $foto['album_id']; ?>"><?php echo $foto['nama_album']; ?></a></p>
                        <?php endif; ?>

                        <p class="card-text">oleh: <?php echo $foto['username']; ?></p>
                        
                        <div class="card-actions">
                            <!-- Tombol Like dan Jumlah Like -->
                            <a href="index.php?like_foto=<?php echo $foto['id']; ?>" class="btn">
                                <i class="fas fa-heart"></i> 
                                <?php
                                    // Hitung jumlah like untuk foto ini
                                    $sql_like_count = "SELECT COUNT(*) as total_likes FROM likes_foto WHERE foto_id = '" . $foto['id'] . "'";
                                    $result_like_count = mysqli_query($koneksi, $sql_like_count);
                                    $like_count = mysqli_fetch_assoc($result_like_count);
                                    echo $like_count['total_likes'];
                                ?>
                            </a>
                            
                            <a href="foto_detail.php?id=<?php echo $foto['id']; ?>" class="btn">Lihat Detail</a>
                            
                            <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] == 'admin' || $_SESSION['user_id'] == $foto['user_id'])): ?>
                                <a href="index.php?delete_foto=<?php echo $foto['id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus foto ini?')">Hapus</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>