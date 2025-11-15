<?php
require_once 'Database.php';
$db = new Database();
$table = 'produk';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $db->sanitize($_GET['id']);

$sql = "DELETE FROM " . $table . " WHERE id = '$id'";

if ($db->execute($sql)) {
    header("Location: index.php?status=hapus_sukses");
    exit();
} else {
    header("Location: index.php?status=hapus_gagal");
    exit();
}
?>