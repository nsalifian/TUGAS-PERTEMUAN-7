<?php
require_once '../../config/database.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM anggota WHERE id_anggota=$id")->fetch_assoc();

if ($_POST) {
    $foto = $data['foto'];

    if ($_FILES['foto']['name']) {
        if ($foto && file_exists("uploads/$foto")) {
            unlink("uploads/$foto");
        }

        $foto = time()."_".$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/$foto");
    }

    $conn->query("UPDATE anggota SET
    nama='$_POST[nama]',
    email='$_POST[email]',
    telepon='$_POST[telepon]',
    alamat='$_POST[alamat]',
    jenis_kelamin='$_POST[jenis_kelamin]',
    pekerjaan='$_POST[pekerjaan]',
    foto='$foto'
    WHERE id_anggota=$id");

    header("Location: index.php");
}
?>

<?php include '../../includes/header.php'; ?>

<form method="POST" enctype="multipart/form-data">
<input name="nama" value="<?= $data['nama'] ?>" class="form-control mb-2">
<input name="email" value="<?= $data['email'] ?>" class="form-control mb-2">
<input name="telepon" value="<?= $data['telepon'] ?>" class="form-control mb-2">

<textarea name="alamat" class="form-control mb-2"><?= $data['alamat'] ?></textarea>

<select name="jenis_kelamin" class="form-control mb-2">
<option <?= $data['jenis_kelamin']=="Laki-laki"?"selected":"" ?>>Laki-laki</option>
<option <?= $data['jenis_kelamin']=="Perempuan"?"selected":"" ?>>Perempuan</option>
</select>

<input name="pekerjaan" value="<?= $data['pekerjaan'] ?>" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-primary">Update</button>
</form>

<?php include '../../includes/footer.php'; ?>