<?php
include "../../config/database.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM anggota WHERE id_anggota=$id")->fetch_assoc();

if ($_POST) {

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];

    $foto = $data['foto'];

    if ($_FILES['foto']['name']) {
        if ($foto && file_exists("uploads/".$foto)) {
            unlink("uploads/".$foto);
        }

        $foto = time().$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/".$foto);
    }

    $conn->query("UPDATE anggota SET 
        nama='$nama',
        email='$email',
        telepon='$telepon',
        foto='$foto'
        WHERE id_anggota=$id
    ");

    header("Location: index.php");
}
?>

<form method="POST" enctype="multipart/form-data">
    <input name="nama" value="<?= $data['nama'] ?>"><br>
    <input name="email" value="<?= $data['email'] ?>"><br>
    <input name="telepon" value="<?= $data['telepon'] ?>"><br>

    <img src="uploads/<?= $data['foto'] ?>" width="80"><br>

    <input type="file" name="foto"><br>

    <button>Update</button>
</form>