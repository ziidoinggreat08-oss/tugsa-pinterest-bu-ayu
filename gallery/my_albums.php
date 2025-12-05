<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once 'koneksi.php';

 $user_id = $_SESSION['user_id'];

// Ambil semua album yang dibuat oleh user yang sedang login
 $sql_album = "SELECT a.*, (SELECT COUNT(*) FROM fotos WHERE album_id = a.id) as foto_count 
              FROM albums a 
              WHERE a.user_id = '$user_id'";
 $result_album = mysqli_query($koneksi, $sql_album);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Album Saya</title>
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
        <h2>Album Saya</h2>
        <div class="gallery-container">
            <?php if (mysqli_num_rows($result_album) > 0): ?>
                <?php while ($album = mysqli_fetch_assoc($result_album)): ?>
                    <div class="card">
                        <div class="card-body" style="text-align: center;">
                            <i class="fas fa-folder" style="font-size: 48px; color: #ffc107;"></i>
                            <h5 class="card-title" style="margin-top: 15px;"><?php echo htmlspecialchars($album['nama_album']); ?></h5>
                            <p class="card-text"><?php echo $album['foto_count']; ?> Foto</p>
                            <a href="album_detail.php?id=<?php echo $album['id']; ?>" class="btn">Lihat Album</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Anda belum membuat album apa pun. <a href="upload.php">Buat album sekarang.</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>