<?php

switch ($page) {

    case 'laporan':
        require_once 'laporan.php';
        break;

    case 'feedback':
        require_once 'feedback.php';
        break;

    case 'kategori':
        require_once 'kategori.php';
        break;

    case 'pengguna':
        require_once 'pengguna.php';
        break;

    default:
        require_once 'dashboard.php';
        break;

}
?>
