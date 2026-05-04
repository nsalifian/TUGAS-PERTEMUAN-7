<?php
require_once '../../config/database.php';
include '../../includes/header.php';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? $_GET['search'] : "";
$where = "";

if ($search != "") {
    $where = "WHERE nama LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR telepon LIKE '%$search%'";
}

// Query
$data = $conn->query("SELECT * FROM anggota $where LIMIT $start, $limit");
$total = $conn->query("SELECT COUNT(*) as total FROM anggota $where")->fetch_assoc()['total'];
$pages = ceil($total / $limit);
?>

<a href="create.php" class="btn btn-primary mb-3">+ Tambah</a>
<a href="export.php" class="btn btn-success mb-3">Export Excel</a>

<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Search..." class="form-control" value="<?= $search ?>">
</form>

<table class="table table-bordered">
<tr>
    <th>Foto</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Telepon</th>
    <th>Status</th>
    <th>JK</th>
    <th>Aksi</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>
<tr>
    <td>
        <?php if($row['foto']) { ?>
            <img src="uploads/<?= $row['foto'] ?>" width="50">
        <?php } ?>
    </td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['telepon'] ?></td>

    <td>
        <span class="badge bg-<?= $row['status']=='Aktif' ? 'success':'secondary' ?>">
            <?= $row['status'] ?>
        </span>
    </td>

    <td>
        <span class="badge bg-info"><?= $row['jenis_kelamin'] ?></span>
    </td>

    <td>
        <a href="edit.php?id=<?= $row['id_anggota'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete.php?id=<?= $row['id_anggota'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

<!-- Pagination -->
<?php for($i=1; $i<=$pages; $i++) { ?>
    <a href="?page=<?= $i ?>&search=<?= $search ?>" class="btn btn-sm btn-outline-primary"><?= $i ?></a>
<?php } ?>

<?php include '../../includes/footer.php'; ?>