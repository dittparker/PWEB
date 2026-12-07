<?php

require_once "koneksi.php";

$username = "aditt";
$password = "aditt321";
$nama_lengkap = "king aditt";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "insert into users (username, password, nama_lengkap) values (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)){
    echo "user ". htmlspecialchars($username) . "'Berhasil dibuat.'";
} else{
    echo "gagal:" . htmlspecialchars(mysqli_stmt_error($stmt));
}