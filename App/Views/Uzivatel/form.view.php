<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
    <div>
        <h1>Upraviť používateľa</h1>
        <p class="subtitle">Zmena mena a prihlasovacieho mena.</p>
    </div>
</section>

<form class="panel form-panel" action="<?= $link->url('uzivatel.save') ?>" method="post">
    <?= \App\Security\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= $h($id) ?>">

    <?php if ($error): ?>
        <p class="form-error" role="alert"><?= $h($error) ?></p>
    <?php endif; ?>

    <div class="form-grid">
        <div class="form-field">
            <label for="account-login">Prihlasovacie meno</label>
            <input id="account-login" name="login" type="text" minlength="3" maxlength="30" pattern="[a-zA-Z0-9._\-]{3,30}" required value="<?= $h($formValues['login']) ?>">
        </div>
        <div class="form-field">
            <label for="account-name">Meno</label>
            <input id="account-name" name="meno" type="text" maxlength="120" pattern=".*\S.*" required value="<?= $h($formValues['meno']) ?>">
        </div>
    </div>

    <div class="form-actions">
        <a class="btn" href="<?= $link->url('uzivatel.index') ?>">Zrušiť</a>
        <button class="btn btn-primary" type="submit">Uložiť</button>
    </div>
</form>