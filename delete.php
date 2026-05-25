<?php
include 'koneksi.php';
$id = $_GET['id'];
mysql_query($koneksi, "DELETE FROM siswa WHERE id='$id'");
header("location:tampil.php");