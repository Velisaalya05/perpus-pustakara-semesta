<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cropped_image'])) {
    $imgData = $_POST['cropped_image'];


    if (!empty($imgData)) {
        $imgData = str_replace('data:image/jpeg;base64,', '', $imgData);
        $imgData = str_replace(' ', '+', $imgData);
        $dataDecoded = base64_decode($imgData);

        $namaFotoBaru = "user_" . $id_user . "_" . time() . ".jpg";
        $folderTujuan = "uploads/" . $namaFotoBaru;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        if (file_put_contents($folderTujuan, $dataDecoded)) {
            
            $queryLama = mysqli_query($koneksi, "SELECT foto FROM user WHERE id = '$id_user'");
            $dataLama = mysqli_fetch_assoc($queryLama);
            
            if (!empty($dataLama['foto']) && file_exists("uploads/" . $dataLama['foto'])) {
                unlink("uploads/" . $dataLama['foto']); 
            }

            $updateQuery = mysqli_query($koneksi, "UPDATE user SET foto = '$namaFotoBaru' WHERE id = '$id_user'");

            if ($updateQuery) {
                echo "<script>
                        alert('Foto profil berhasil diperbarui!');
                        window.location.href = 'user_profil.php';
                      </script>";
                exit;
            } else {
                echo "Gagal memperbarui data foto di database: " . mysqli_error($koneksi);
            }
        } else {
            echo "Gagal mengunggah dan menulis file foto ke dalam server.";
        }
    } else {
        header("Location: user_profil.php");
        exit;
    }
} else {
    header("Location: user_profil.php");
    exit;
}
?>