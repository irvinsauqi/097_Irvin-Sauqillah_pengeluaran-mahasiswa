<h1 class="h3 mb-3"><?= html_escape($judul) ?></h1>
<?php if (validation_errors()): ?>
  <div class="alert alert-danger" role="alert"><?= validation_errors() ?></div>
<?php endif; ?>
<div class="card"><div class="card-body">
<form method="post" action="<?= site_url($aksi) ?>">

  <div class="mb-3">
    <label class="form-label" for="mahasiswa_id">Mahasiswa</label>
    <select class="form-select" id="mahasiswa_id" name="mahasiswa_id">
      <option value="">-- Pilih mahasiswa --</option>
      <?php foreach ($mahasiswa as $m): ?>
      <option value="<?= $m->id ?>" <?= set_select('mahasiswa_id', $m->id, $row && $row->mahasiswa_id == $m->id) ?>><?= html_escape($m->nama) ?> (<?= html_escape($m->nim) ?>) - <?= html_escape($m->tahun) ?> <?= html_escape($m->nama_kelas) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label" for="tanggal">Tanggal</label>
      <input class="form-control" type="date" id="tanggal" name="tanggal"
        value="<?= html_escape(set_value('tanggal', $row ? $row->tanggal : date('Y-m-d'))) ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label" for="kategori">Kategori</label>
      <select class="form-select" id="kategori" name="kategori">
        <option value="">-- Pilih kategori --</option>
        <?php foreach ($kategori as $k): ?>
        <option value="<?= html_escape($k) ?>" <?= set_select('kategori', $k, $row && $row->kategori === $k) ?>><?= html_escape($k) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label" for="nominal">Nominal (Rp)</label>
      <input class="form-control" type="number" min="1" id="nominal" name="nominal" placeholder="15000"
        value="<?= html_escape(set_value('nominal', $row ? $row->nominal : '')) ?>">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="keterangan">Keterangan</label>
    <input class="form-control" id="keterangan" name="keterangan" placeholder="Makan siang di kantin"
      value="<?= html_escape(set_value('keterangan', $row ? $row->keterangan : '')) ?>">
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a class="btn btn-outline-secondary" href="<?= site_url('pengeluaran') ?>">Kembali</a>
</form>
</div></div>