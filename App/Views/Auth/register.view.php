<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
  <div>
    <h1>Registrácia</h1>
    <p class="subtitle">Vytvor si účet na správu vlastných vozidiel.</p>
  </div>
</section>
<form class="panel form-panel" action="<?= $link->url('auth.register') ?>" method="post">
  <?= \App\Security\Csrf::field() ?>
  <?php if ($error): ?><p class="form-error" role="alert"><?= $h($error) ?></p><?php endif; ?>
  <div class="form-grid">
    <div class="form-field">
      <label for="register-login">Prihlasovacie meno</label>
      <input id="register-login" name="login" type="text" minlength="3" maxlength="30" pattern="[a-zA-Z0-9._\-]{3,30}" required value="<?= $h($formValues['login']) ?>" autocomplete="username">
    </div>
    <div class="form-field">
      <label for="register-meno">Meno</label>
      <input id="register-meno" name="meno" type="text" maxlength="120" pattern=".*\S.*" required value="<?= $h($formValues['meno']) ?>" autocomplete="name">
    </div>
    <div class="form-field">
      <label for="register-heslo">Heslo (minimálne 8 znakov)</label>
      <input id="register-heslo" name="heslo" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <div class="form-field">
      <label for="register-heslo-potvrdenie">Potvrdenie hesla</label>
      <input id="register-heslo-potvrdenie" name="heslo_potvrdenie" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
  </div>
  <div class="form-actions">
    <a class="btn" href="<?= $link->url('auth.login') ?>">Späť na prihlásenie</a>
    <button class="btn btn-primary" type="submit">Registrovať sa</button>
  </div>
</form>

<script src="<?= $link->asset('js/registracia.js') ?>" defer></script>
