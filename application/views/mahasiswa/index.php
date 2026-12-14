<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Data Mahasiswa</h1>
  <a class="btn btn-primary" href="<?= site_url('mahasiswa/tambah') ?>">+ Tambah</a>
</div>
<div class="table-responsive bg-white border rounded-3">
<table class="table table-striped align-middle mb-0">
<thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Angkatan</th><th>Kelas</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $i => $r): ?>
<tr><td><?= $i + 1 ?></td><td><?= html_escape($r->nim) ?></td><td><?= html_escape($r->nama) ?></td><td><?= html_escape($r->tahun) ?></td><td><?= html_escape($r->nama_kelas) ?></td>
<td class="text-nowrap">
  <a class="btn btn-sm btn-outline-primary" href="<?= site_url('mahasiswa/edit/' . $r->id) ?>">Ubah</a>
  <a class="btn btn-sm btn-outline-danger" href="<?= site_url('mahasiswa/hapus/' . $r->id) ?>"
     onclick="return confirm('Yakin data ini akan dihapus?')">Hapus</a>
</td></tr>
<?php endforeach; ?>
<?php if (empty($rows)): ?><tr><td colspan="6">Belum ada data.</td></tr><?php endif; ?>
</tbody>

</table>
</div>