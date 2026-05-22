<?php
include 'koneksi.php';
$periode = $_GET['periode'];

// Query EX-OFF
$query_exoff = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE departemen_id = 'EX-OFF' AND periode = '$periode'");
// ... [Tuliskan kodingan tampilan EX-OFF kamu di sini] ...

// Query Departemen
$query_dept = mysqli_query($koneksi, "SELECT * FROM departemen WHERE id != 'EX-OFF'");
// ... [Tuliskan kodingan tampilan Modal Departemen kamu di sini] ...
?>