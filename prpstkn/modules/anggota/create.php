<?php
require_once '../../config/database.php';

if ($_POST) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];

    // VALIDASI
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email tidak valid");
    }

    if (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        die("Telepon tidak valid");
    }

    // umur
    $tgl = new DateTime($_POST['tanggal_lahir']);
    $umur = $tgl->diff(new DateTime())->y;
    if ($umur < 10) {
        die("Umur minimal 10 tahun");
    }

    // upload foto
    $foto = "";
    if ($_FILES['foto']['name']) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }

    $conn->query("INSERT INTO anggota 
    (kode_anggota,nama,email,telepon,alamat,tanggal_lahir,jenis_kelamin,pekerjaan,tanggal_daftar,foto) 
    VALUES 
    ('$_POST[kode_anggota]','$nama','$email','$telepon','$_POST[alamat]','$_POST[tanggal_lahir]',
    '$_POST[jenis_kelamin]','$_POST[pekerjaan]',CURDATE(),'$foto')");

    header("Location: index.php");
}
?>

<?php include '../../includes/header.php'; ?>

<form method="POST" enctype="multipart/form-data">
<input name="kode_anggota" class="form-control mb-2" placeholder="Kode" required>
<input name="nama" class="form-control mb-2" placeholder="Nama" required>
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input name="telepon" class="form-control mb-2" placeholder="Telepon" required>
<textarea name="alamat" class="form-control mb-2"></textarea>
<input type="date" name="tanggal_lahir" class="form-control mb-2" required>

<select name="jenis_kelamin" class="form-control mb-2">
    <option>Laki-laki</option>
    <option>Perempuan</option>
</select>

<input name="pekerjaan" class="form-control mb-2" placeholder="Pekerjaan">
<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-success">Simpan</button>
</form>

<?php include '../../includes/footer.php'; ?>