<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'news_web', 3306);
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
} else {
    echo 'Koneksi berhasil!';
}