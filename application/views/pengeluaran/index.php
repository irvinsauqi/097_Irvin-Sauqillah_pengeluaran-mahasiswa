<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Data Pengeluaran</h1>
  <a class="btn btn-primary" href="<?= site_url('pengeluaran/tambah') ?>">+ Tambah</a>
</div>
<div class="table-responsive bg-white border rounded-3">
<table class="table table-striped align-middle mb-0">
<thead><tr><th>No</th><th>Tanggal</th><th>Mahasiswa</th><th>Kelas</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $i => $r): ?>
<tr><td><?= $i + 1 ?></td><td><?= html_escape($r->tanggal) ?></td><td><?= html_escape($r->nama) ?><br><small class="text-muted"><?= html_escape($r->nim) ?></small></td>
<td><?= html_escape($r->tahun) ?> <?= html_escape($r->nama_kelas) ?></td>
<td><span class="badge text-bg-secondary"><?= html_escape($r->kategori) ?></span></td>
<td><?= html_escape($r->keterangan) ?></td><td class="text-end"><?= rupiah($r->nominal) ?></td>
<td class="text-nowrap">
  <a class="btn btn-sm btn-outline-primary" href="<?= site_url('pengeluaran/edit/' . $r->id) ?>">Ubah</a>
  <a class="btn btn-sm btn-outline-danger" href="<?= site_url('pengeluaran/hapus/' . $r->id) ?>"
     onclick="return confirm('Yakin data ini akan dihapus?')">Hapus</a>
</td></tr>
<?php endforeach; ?>
<?php if (empty($rows)): ?><tr><td colspan="8">Belum ada data.</td></tr><?php endif; ?>
</tbody>
<tfoot><tr><th colspan="6" class="text-end">Total pengeluaran</th><th class="text-end"><?= rupiah($total) ?></th><th></th></tr></tfoot>
</table>
</div>