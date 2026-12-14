<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Data Angkatan</h1>
  <a class="btn btn-primary" href="<?= site_url('angkatan/tambah') ?>">+ Tambah</a>
</div>
<div class="table-responsive bg-white border rounded-3">
<table class="table table-striped align-middle mb-0">
<thead><tr><th>No</th><th>Tahun Angkatan</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $i => $r): ?>
<tr><td><?= $i + 1 ?></td><td><?= html_escape($r->tahun) ?></td>
<td class="text-nowrap">
  <a class="btn btn-sm btn-outline-primary" href="<?= site_url('angkatan/edit/' . $r->id) ?>">Ubah</a>
  <a class="btn btn-sm btn-outline-danger" href="<?= site_url('angkatan/hapus/' . $r->id) ?>"
     onclick="return confirm('Yakin data ini akan dihapus?')">Hapus</a>
</td></tr>
<?php endforeach; ?>
<?php if (empty($rows)): ?><tr><td colspan="3">Belum ada data.</td></tr><?php endif; ?>
</tbody>

</table>
</div>