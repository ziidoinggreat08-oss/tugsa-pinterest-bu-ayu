<?php
session_start();
require_once 'koneksi.php';

if (!isset($_GET['id'])) { header("Location: my_albums.php"); exit(); }
 $album_id = mysqli_real_escape_string($koneksi, $_GET['id']);

// --- PROSES LIKE ALBUM ---
if (isset($_GET['like_album'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $sql_check = "SELECT * FROM likes_album WHERE album_id = '$album_id' AND user_id = '$user_id'";
        $result_check = mysqli_query($koneksi, $sql_check);
        if (mysqli_num_rows($result_check) > 0) {
            $sql_unlike = "DELETE FROM likes_album WHERE album_id = '$album_id' AND user_id = '$user_id'";
            mysqli_query($koneksi, $sql_unlike);
        } else {
            $sql_like = "INSERT INTO likes_album (album_id, user_id) VALUES ('$album_id', '$user_id')";
            mysqli_query($koneksi, $sql_like);
        }
    }
    header("Location: album_detail.php?id=" . $album_id);
    exit();
}

// Ambil data album
 $sql_album = "SELECT a.*, u.username FROM albums a JOIN users u ON a.user_id = u.id WHERE a.id = '$album_id'";
 $result_album = mysqli_query($koneksi, $sql_album);
 $album = mysqli_fetch_assoc($result_album);

// Jika album tidak ditemukan, kembali ke halaman album
if (!$album) {
    header("Location: my_albums.php");
    exit();
}

// **QUERY YANG SUDAH DIPERBAIKI: Ambil semua foto di dalam album**
 $sql_foto = "SELECT * FROM fotos WHERE album_id = '$album_id'";
 $result_foto = mysqli_query($koneksi, $sql_foto);

// Hitung jumlah like album
 $sql_like_count = "SELECT COUNT(*) as total_likes FROM likes_album WHERE album_id = '$album_id'";
 $result_like_count = mysqli_query($koneksi, $sql_like_count);
 $like_count = mysqli_fetch_assoc($result_like_count);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Album</title>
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
            <span>Halo, <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1><?php echo htmlspecialchars($album['nama_album']); ?></h1>
            <p>oleh: <?php echo htmlspecialchars($album['username']); ?></p>
            
            <!-- Tombol Like Album -->
            <a href="album_detail.php?id=<?php echo $album_id; ?>&like_album=true" class="btn" style="font-size: 18px;">
                <i class="fas fa-heart"></i> Like Album (<?php echo $like_count['total_likes']; ?>)
            </a>
        </div>

        <div class="gallery-container">
            <?php if (mysqli_num_rows($result_foto) > 0): ?>
                <?php while ($foto = mysqli_fetch_assoc($result_foto)): ?>
                    <div class="card">
                        <a href="foto_detail.php?id=<?php echo $foto['id']; ?>">
                            <img src="uploads/<?php echo htmlspecialchars($foto['lokasi_file']); ?>" alt="..." class="card-image">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($foto['judul_foto']); ?></h5>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Album ini masih kosong. <a href="upload.php">Upload foto</a> untuk mengisi album ini.</p>
            <?php endif; ?>
        </div>
        
        <a href="my_albums.php" style="display: inline-block; margin-top: 20px;">&larr; Kembali ke Daftar Album</a>
    </div>
</body>
</html>