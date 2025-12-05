<?php
session_start();
require_once 'koneksi.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
 $foto_id = $_GET['id'];

// --- PROSES HAPUS KOMENTAR ---
if (isset($_GET['delete_comment'])) {
    $comment_id = $_GET['delete_comment'];
    $sql_comment = "SELECT * FROM komentar_foto WHERE id = '$comment_id'";
    $result_comment = mysqli_query($koneksi, $sql_comment);
    $comment = mysqli_fetch_assoc($result_comment);

    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin' || (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['user_id'])) {
        $sql_delete = "DELETE FROM komentar_foto WHERE id = '$comment_id'";
        mysqli_query($koneksi, $sql_delete);
    }
    header("Location: foto_detail.php?id=" . $foto_id);
    exit();
}

// --- PROSES LIKE FOTO ---
if (isset($_GET['like_foto'])) {
    if (isset($_SESSION['user_id'])) {
        $sql_check = "SELECT * FROM likes_foto WHERE foto_id = '$foto_id' AND user_id = '" . $_SESSION['user_id'] . "'";
        $result_check = mysqli_query($koneksi, $sql_check);
        if (mysqli_num_rows($result_check) > 0) {
            $sql_unlike = "DELETE FROM likes_foto WHERE foto_id = '$foto_id' AND user_id = '" . $_SESSION['user_id'] . "'";
            mysqli_query($koneksi, $sql_unlike);
        } else {
            $sql_like = "INSERT INTO likes_foto (foto_id, user_id) VALUES ('$foto_id', '" . $_SESSION['user_id'] . "')";
            mysqli_query($koneksi, $sql_like);
        }
    }
    header("Location: foto_detail.php?id=" . $foto_id);
    exit();
}

// --- PROSES TAMBAH KOMENTAR ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['komentar'])) {
    $isi_komentar = $_POST['komentar'];
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO komentar_foto (foto_id, user_id, isi_komentar) VALUES ('$foto_id', '$user_id', '$isi_komentar')";
    mysqli_query($koneksi, $sql);
    header("Location: foto_detail.php?id=" . $foto_id);
    exit();
}

// AMBIL DATA FOTO
 $sql_foto = "SELECT f.*, u.username FROM fotos f JOIN users u ON f.user_id = u.id WHERE f.id = '$foto_id'";
 $result_foto = mysqli_query($koneksi, $sql_foto);
 $foto = mysqli_fetch_assoc($result_foto);

// AMBIL DATA KOMENTAR
 $sql_komentar = "SELECT k.*, u.username FROM komentar_foto k JOIN users u ON k.user_id = u.id WHERE k.foto_id = '$foto_id' ORDER BY k.id DESC";
 $result_komentar = mysqli_query($koneksi, $sql_komentar);

// HITUNG JUMLAH LIKE
 $sql_like_count = "SELECT COUNT(*) as total_likes FROM likes_foto WHERE foto_id = '$foto_id'";
 $result_like_count = mysqli_query($koneksi, $sql_like_count);
 $like_count = mysqli_fetch_assoc($result_like_count);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Foto</title>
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
        <div style="text-align: center;">
            <img src="uploads/<?php echo $foto['lokasi_file']; ?>" alt="<?php echo $foto['judul_foto']; ?>" style="max-width: 80%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
            <h2><?php echo $foto['judul_foto']; ?></h2>
            <p>Diunggah oleh: <strong><?php echo $foto['username']; ?></strong></p>
            
            <!-- TOMBOL LIKE DAN BAGIKAN -->
            <div style="margin-top: 20px;">
                <a href="foto_detail.php?id=<?php echo $foto_id; ?>&like_foto=true" class="btn">
                    <i class="fas fa-heart"></i> Like (<?php echo $like_count['total_likes']; ?>)
                </a>
                
                <div class="share-btn" style="display:inline-block; position:relative;">
                    <button class="btn"><i class="fas fa-share-alt"></i> Bagikan</button>
                    <div class="share-dropdown" style="display:none; position:absolute; background:white; border:1px solid #ccc; padding:5px; right:0; min-width:150px;">
                        <a href="#" onclick="copyLink('http://<?php echo $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/foto_detail.php?id=' . $foto['id']; ?>'); return false;" style="display:block; padding:5px;">Salin Link</a>
                        <a href="https://wa.me/?text=Lihat foto keren ini: http://<?php echo $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/foto_detail.php?id=' . $foto['id']; ?>" target="_blank" style="display:block; padding:5px;">WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        
        <h3>Komentar</h3>
        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="post" style="margin-bottom: 20px;">
                <div class="form-group"><textarea name="komentar" placeholder="Tulis komentar..." required></textarea></div>
                <button type="submit" class="btn">Kirim Komentar</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Login</a> untuk berkomentar.</p>
        <?php endif; ?>

        <?php while ($komentar = mysqli_fetch_assoc($result_komentar)): ?>
            <div style="border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
                <strong><?php echo $komentar['username']; ?></strong>
                <p><?php echo $komentar['isi_komentar']; ?></p>
                <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] == 'admin' || $_SESSION['user_id'] == $komentar['user_id'])): ?>
                    <a href="foto_detail.php?id=<?php echo $foto_id; ?>&delete_comment=<?php echo $komentar['id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus komentar ini?')">Hapus</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
    <script>
        document.querySelector('.share-btn button').addEventListener('click', function(e) {
            e.stopPropagation();
            var dropdown = this.nextElementSibling;
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
        window.addEventListener('click', function() {
            document.querySelector('.share-dropdown').style.display = 'none';
        });
        function copyLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert('Link berhasil disalin!');
            });
        }
    </script>
</body>
</html>