<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
  <div>
    <h1>Administrácia používateľov</h1>
    <p class="subtitle">Aktivácia a deaktivácia používateľských účtov.</p>
  </div>
</section>
<section class="panel vehicle-list-panel">
  <div class="table-wrap">
    <table class="records-table">
      <thead><tr><th>Login</th><th>Meno</th><th>Rola</th><th>Stav</th><th>Akcia</th></tr></thead>
      <tbody>
      <?php foreach ($pouzivatelia as $account): ?>
        <tr>
          <td data-label="Login"><?= $h($account->login) ?></td>
          <td data-label="Meno"><?= $h($account->meno) ?></td>
          <td data-label="Rola"><?= $h($account->rola) ?></td>
          <td data-label="Stav"><?= $account->aktivny ? 'Aktívny' : 'Neaktívny' ?></td>
          <td data-label="Akcia">
            <?php if ($account->id !== $user->getIdentity()->id): ?>
              <form method="post" action="<?= $link->url('uzivatel.toggle') ?>">
                <input type="hidden" name="id" value="<?= $account->id ?>">
                <button class="btn btn-small" type="submit"><?= $account->aktivny ? 'Deaktivovať' : 'Aktivovať' ?></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
