<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once 'koneksi.php';

 $user_id = $_SESSION['user_id'];

// Proses Unlike (hapus dari favorit)
if (isset($_GET['unlike_foto'])) {
    $foto_id = $_GET['unlike_foto'];
    $sql_unlike = "DELETE FROM likes_foto WHERE foto_id = '$foto_id' AND user_id = '$user_id'";
    mysqli_query($koneksi, $sql_unlike);
    header("Location: favorites.php");
    exit();
}

// Ambil semua foto yang di-like oleh user yang sedang login
 $sql = "SELECT f.*, u.username 
        FROM fotos f 
        JOIN users u ON f.user_id = u.id 
        JOIN likes_foto lf ON f.id = lf.foto_id 
        WHERE lf.user_id = '$user_id'";
 $result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Favorit Saya</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- NAVBAR LENGKAP -->
    <div class="navbar">
        <div><a href="index.php">MyGallery</a></div>
        <div>
            <a href="upload.php">Upload Foto</a>
            <a href="my_albums.php">Album Saya</a>
            <a href="favorites.php">Liked</a>
            <a href="upload_album.php">tambah album</a>
            <span>Halo, <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Liked photo</h2>
        <div class="gallery-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($foto = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <a href="foto_detail.php?id=<?php echo $foto['id']; ?>">
                            <img src="uploads/<?php echo $foto['lokasi_file']; ?>" alt="..." class="card-image">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $foto['judul_foto']; ?></h5>
                            <p class="card-text">oleh: <?php echo $foto['username']; ?></p>
                            <div class="card-actions">
                                <!-- Tombol untuk menghapus dari favorit -->
                                <a href="favorites.php?unlike_foto=<?php echo $foto['id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus dari Liked?')">
                                    <i class="fas fa-heart-broken"></i> Hapus dari Liked
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Anda belum memiliki foto favorit. Klik tombol "Like" pada foto di halaman utama untuk menambahkannya di sini.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>