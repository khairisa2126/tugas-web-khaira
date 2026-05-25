<?php
$koneksi =mysql_connect("localhost", "root", "", "db_sekolah");
if (!$koneksi) {
	die("koneksi ke gudang data gagal: ". mysql_connect_error());
}
?>