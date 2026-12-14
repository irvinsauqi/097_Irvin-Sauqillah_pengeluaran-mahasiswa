<h1 class="h3 mb-3"><?= html_escape($judul) ?></h1>
<?php if (validation_errors()): ?>
  <div class="alert alert-danger" role="alert"><?= validation_errors() ?></div>
<?php endif; ?>
<div class="card"><div class="card-body">
<form method="post" action="<?= site_url($aksi) ?>">

  <div class="mb-3">
    <label class="form-label" for="angkatan_id">Angkatan</label>
    <select class="form-select" id="angkatan_id" name="angkatan_id">
      <option value="">-- Pilih angkatan --</option>
      <?php foreach ($angkatan as $a): ?>
      <option value="<?= $a->id ?>" <?= set_select('angkatan_id', $a->id, $row && $row->angkatan_id == $a->id) ?>><?= html_escape($a->tahun) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label" for="nama_kelas">Nama kelas</label>
    <input class="form-control" id="nama_kelas" name="nama_kelas" placeholder="A"
      value="<?= html_escape(set_value('nama_kelas', $row ? $row->nama_kelas : '')) ?>">
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= site_url('kelas') ?>">Kembali</a>
</form>
</div></div>