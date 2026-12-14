<div class="p-4 p-md-5 mb-4 bg-white border rounded-3">
  <h1 class="h2">Aplikasi Pencatatan Pengeluaran Mahasiswa</h1>
  <p class="lead mb-2">Program Studi Pendidikan Informatika</p>
  <p class="mb-0">Mencatat pengeluaran mahasiswa dalam satu program studi, tersusun dari
  <strong>angkatan &rarr; kelas &rarr; mahasiswa &rarr; pengeluaran</strong>:
  tanggal, kategori, keterangan, dan nominal.</p>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
    <div class="text-muted">Angkatan</div><div class="display-6"><?= $jumlah_angkatan ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
    <div class="text-muted">Kelas</div><div class="display-6"><?= $jumlah_kelas ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
    <div class="text-muted">Mahasiswa</div><div class="display-6"><?= $jumlah_mahasiswa ?></div></div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
    <div class="text-muted">Total pengeluaran (<?= $jumlah_pengeluaran ?> catatan)</div>
    <div class="h3 mb-0"><?= rupiah($total_pengeluaran) ?></div></div></div></div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
  <h2 class="h4 mb-0">Pengeluaran Terbaru</h2>
  <a class="btn btn-primary" href="<?= site_url('pengeluaran/tambah') ?>">+ Tambah Pengeluaran</a>
</div>
<div class="table-responsive bg-white border rounded-3 mt-3">
<table class="table table-striped mb-0">
  <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Kelas</th><th>Kategori</th><th>Keterangan</th><th class="text-end">Nominal</th></tr></thead>
  <tbody>
  <?php foreach ($pengeluaran_terbaru as $r): ?>
    <tr><td><?= html_escape($r->tanggal) ?></td><td><?= html_escape($r->nama) ?></td>
    <td><?= html_escape($r->tahun) ?> <?= html_escape($r->nama_kelas) ?></td>
    <td><span class="badge text-bg-secondary"><?= html_escape($r->kategori) ?></span></td>
    <td><?= html_escape($r->keterangan) ?></td><td class="text-end"><?= rupiah($r->nominal) ?></td></tr>
  <?php endforeach; ?>
  <?php if (empty($pengeluaran_terbaru)): ?><tr><td colspan="6">Belum ada data pengeluaran.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>