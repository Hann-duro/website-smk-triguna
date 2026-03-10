<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$file = "pages/" . $page . ".html";

if (file_exists($file)) {
    include $file;
} else {
    echo "<h2>Halaman tidak ditemukan!</h2>";
}
?>
