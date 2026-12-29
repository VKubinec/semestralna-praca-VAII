<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
  <div>
    <h1>Prihlásenie</h1>
    <p class="subtitle">Prihlás sa do správy svojich vozidiel.</p>
  </div>
</section>
<form class="panel form-panel" action="<?= $link->url('auth.login') ?>" method="post">
  <?= \App\Security\Csrf::field() ?>
  <?php if ($error): ?><p class="form-error" role="alert"><?= $h($error) ?></p><?php endif; ?>
  <div class="form-grid">
    <div class="form-field">
      <label for="login">Prihlasovacie meno</label>
      <input id="login" name="login" type="text" autocomplete="username" minlength="3" maxlength="30" pattern="[a-zA-Z0-9._\-]{3,30}" required value="<?= $h($login) ?>">
    </div>
    <div class="form-field">
      <label for="heslo">Heslo</label>
      <input id="heslo" name="heslo" type="password" autocomplete="current-password" maxlength="72" required>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="<?= $link->url('auth.register') ?>">Registrácia</a>
    <button class="btn btn-primary" type="submit">Prihlásiť sa</button>
  </div>
</form>
