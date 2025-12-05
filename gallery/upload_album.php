<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once 'koneksi.php';

// --- PROSES BUAT ALBUM BARU ---
if (isset($_POST['buat_album'])) {
    $nama_album = $_POST['nama_album'];
    // Menggunakan mysqli_real_escape_string untuk keamanan
    $nama_album_escaped = mysqli_real_escape_string($koneksi, $nama_album);
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO albums (nama_album, user_id) VALUES ('$nama_album_escaped', '$user_id')";
    mysqli_query($koneksi, $sql);
    $_SESSION['success'] = "Album berhasil dibuat!";
    header("Location: index.php");
    exit();
}

// --- PROSES UPLOAD FOTO ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['foto'])) {
    $judul_foto = $_POST['judul_foto'];
    $judul_foto_escaped = mysqli_real_escape_string($koneksi, $judul_foto);
    $user_id = $_SESSION['user_id'];

    // Ambil nilai album_id dari form
    $album_id_post = $_POST['album_id'];

    // Jika tidak ada album yang dipilih (kosong), atur nilai album_id menjadi NULL di database
    if (empty($album_id_post)) {
        $album_id_sql = "NULL";
    } else {
        // Jika ada album yang dipilih, gunakan ID-nya
        $album_id_escaped = mysqli_real_escape_string($koneksi, $album_id_post);
        $album_id_sql = "'" . $album_id_escaped . "'";
    }

    $file_name = $_FILES['foto']['name'];
    $file_tmp = $_FILES['foto']['tmp_name'];
    $new_file_name = time() . "_" . basename($file_name); // Menggunakan basename untuk keamanan
    $upload_path = 'uploads/' . $new_file_name;

    if (move_uploaded_file($file_tmp, $upload_path)) {
        // Query yang sudah benar
        $sql = "INSERT INTO fotos (judul_foto, lokasi_file, user_id, album_id) VALUES ('$judul_foto_escaped', '$new_file_name', '$user_id', $album_id_sql)";
        if (mysqli_query($koneksi, $sql)) {
            $_SESSION['success'] = "Foto berhasil diupload!";
        } else {
            $_SESSION['error'] = "Gagal menyimpan data foto ke database.";
        }
    } else {
        $_SESSION['error'] = "Gagal mengupload file.";
    }
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Foto</title>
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
        <div class="form-container">
            
            <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>
            <?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
        
            <hr>
            
            <!-- Form untuk membuat album baru -->
            <h3>Buat Album Baru</h3>
            <form method="post">
                <input type="hidden" name="buat_album" value="1">
                <div class="form-group"><label>Nama Album</label><input type="text" name="nama_album" required></div>
                <button type="submit" class="btn">Buat Album</button>
            </form>
        </div>
    </div>
</body>
</html>