<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($judul) ?> - Pencatatan Pengeluaran Mahasiswa</title>
<link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('beranda') ?>">Pengeluaran Mahasiswa</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('beranda') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('angkatan') ?>">Angkatan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('kelas') ?>">Kelas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('mahasiswa') ?>">Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('pengeluaran') ?>">Pengeluaran</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if ($this->session->flashdata('pesan')): ?>
  <div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('pesan')) ?></div>
<?php endif; ?>