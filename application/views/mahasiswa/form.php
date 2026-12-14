<h1 class="h3 mb-3"><?= html_escape($judul) ?></h1>
<?php if (validation_errors()): ?>
  <div class="alert alert-danger" role="alert"><?= validation_errors() ?></div>
<?php endif; ?>
<div class="card"><div class="card-body">
<form method="post" action="<?= site_url($aksi) ?>">

  <div class="mb-3">
    <label class="form-label" for="kelas_id">Kelas</label>
    <select class="form-select" id="kelas_id" name="kelas_id">
      <option value="">-- Pilih kelas --</option>
      <?php foreach ($kelas as $k): ?>
      <option value="<?= $k->id ?>" <?= set_select('kelas_id', $k->id, $row && $row->kelas_id == $k->id) ?>>Angkatan <?= html_escape($k->tahun) ?> - Kelas <?= html_escape($k->nama_kelas) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label" for="nim">NIM</label>
    <input class="form-control" id="nim" name="nim"
      value="<?= html_escape(set_value('nim', $row ? $row->nim : '')) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label" for="nama">Nama mahasiswa</label>
    <input class="form-control" id="nama" name="nama"
      value="<?= html_escape(set_value('nama', $row ? $row->nama : '')) ?>">
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= site_url('mahasiswa') ?>">Kembali</a>
</form>
</div></div>