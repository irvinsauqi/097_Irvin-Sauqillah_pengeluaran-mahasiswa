<h2>Login Admin</h2>
<?php if ($this->session->flashdata('error')): ?>
<p style="color:red">
<?= $this->session->flashdata('error') ?>
</p>
<?php endif; ?>
<form method="post" action="<?= site_url('auth/proses') ?>">
Username: <input name="username" required><br>
Password: <input type="password" name="password" required><br>
<button type="submit">Masuk</button>
</form>
