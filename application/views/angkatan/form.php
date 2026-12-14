<h1 class="h3 mb-3"><?= html_escape($judul) ?></h1>
<?php if (validation_errors()): ?>
  <div class="alert alert-danger" role="alert"><?= validation_errors() ?></div>
<?php endif; ?>
<div class="card"><div class="card-body">
<form method="post" action="<?= site_url($aksi) ?>">

  <div class="mb-3">
    <label class="form-label" for="tahun">Tahun angkatan</label>
    <input class="form-control" type="number" id="tahun" name="tahun" placeholder="2024"
      value="<?= html_escape(set_value('tahun', $row ? $row->tahun : '')) ?>">
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= site_url('angkatan') ?>">Kembali</a>
</form>
</div></div>