<?php
 
 


$controller = strtolower(is_string($_GET['c'] ?? null) ? $_GET['c'] : 'home');
$action = strtolower(is_string($_GET['a'] ?? null) ? $_GET['a'] : 'index');
$isVehiclePage = $controller === 'vozidlo' || ($controller === 'home' && $action === 'detail');
$isServicePage = $controller === 'servis';
$isFuelPage = $controller === 'tankovanie';
$isAuthPage = $controller === 'auth';
$isDocumentPage = $controller === 'dokument';
$isAdminPage = $controller === 'uzivatel';
$isOverviewPage = !$isVehiclePage && !$isServicePage && !$isFuelPage && !$isDocumentPage && !$isAdminPage && !$isAuthPage;
$pageTitle = $isAuthPage ? ($action === 'register' ? 'Registrácia' : 'Prihlásenie') : ($isAdminPage ? 'Administrácia' : ($isFuelPage ? 'Tankovania' : ($isServicePage ? 'Servisná história' : ($action === 'detail' ? 'Detail vozidla' : ($isVehiclePage ? 'Moje vozidlá' : 'Prehľad')))));
if ($isDocumentPage) {
    $pageTitle = 'Dokumenty';
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spr&aacute;va vozidiel - <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-mark">SV</div>
        <span>Spr&aacute;va vozidiel</span>
      </div>

      <?php if ($user->isLoggedIn()): ?>
      <nav aria-label="Hlavn&aacute; navig&aacute;cia">
        <ul class="nav-list">
          <li><a class="nav-link<?= $isOverviewPage ? ' active' : '' ?>" href="<?= $link->url('home.index') ?>">Preh&#318;ad</a></li>
          <li><a class="nav-link<?= $isVehiclePage ? ' active' : '' ?>" href="<?= $link->url('vozidlo.index') ?>">Moje vozidl&aacute;</a></li>
          <li><a class="nav-link<?= $isServicePage ? ' active' : '' ?>" href="<?= $link->url('servis.index') ?>">Servisn&aacute; hist&oacute;ria</a></li>
          <li><a class="nav-link<?= $isFuelPage ? ' active' : '' ?>" href="<?= $link->url('tankovanie.index') ?>">Tankovania</a></li>
          <li><a class="nav-link<?= $isDocumentPage ? ' active' : '' ?>" href="<?= $link->url('dokument.index') ?>">Dokumenty</a></li>
          <?php if ($user->getIdentity() instanceof \App\Auth\UserIdentity && $user->getIdentity()->getRole() === 'ADMIN'): ?>
            <li><a class="nav-link<?= $isAdminPage ? ' active' : '' ?>" href="<?= $link->url('uzivatel.index') ?>">Administrácia</a></li>
          <?php endif; ?>
        </ul>

        <div class="mobile-nav">
          <a class="<?= $isOverviewPage ? 'active' : '' ?>" href="<?= $link->url('home.index') ?>">Preh&#318;ad</a>
          <a class="<?= $isVehiclePage ? 'active' : '' ?>" href="<?= $link->url('vozidlo.index') ?>">Vozidl&aacute;</a>
          <a class="<?= $isServicePage ? 'active' : '' ?>" href="<?= $link->url('servis.index') ?>">Servis</a>
          <a class="<?= $isFuelPage ? 'active' : '' ?>" href="<?= $link->url('tankovanie.index') ?>">Tankovania</a>
          <a class="<?= $isDocumentPage ? 'active' : '' ?>" href="<?= $link->url('dokument.index') ?>">Dokumenty</a>
          <?php if ($user->getIdentity() instanceof \App\Auth\UserIdentity && $user->getIdentity()->getRole() === 'ADMIN'): ?>
            <a class="<?= $isAdminPage ? 'active' : '' ?>" href="<?= $link->url('uzivatel.index') ?>">Administrácia</a>
          <?php endif; ?>
        </div>
      </nav>

      <div class="sidebar-bottom">
        <form action="<?= $link->url('auth.logout') ?>" method="post">
          <?= \App\Security\Csrf::field() ?>
          <button class="btn" type="submit">Odhlásiť sa</button>
        </form>
      </div>
      <?php else: ?>
      <nav aria-label="Prihlásenie">
        <ul class="nav-list">
          <li><a class="nav-link<?= $action === 'login' ? ' active' : '' ?>" href="<?= $link->url('auth.login') ?>">Prihlásenie</a></li>
          <li><a class="nav-link<?= $action === 'register' ? ' active' : '' ?>" href="<?= $link->url('auth.register') ?>">Registrácia</a></li>
        </ul>
        <div class="mobile-nav">
          <a href="<?= $link->url('auth.login') ?>">Prihlásenie</a>
          <a href="<?= $link->url('auth.register') ?>">Registrácia</a>
        </div>
      </nav>
      <?php endif; ?>
    </aside>

    <div class="app-body">
      <header class="topbar">
        <div class="topbar-title">Spr&aacute;va vozidiel</div>
        <?php if ($user->isLoggedIn()): ?>
          <div class="user">
              <div class="user-avatar" aria-hidden="true">
                  <?= htmlspecialchars(preg_match('/^\s*(\S)/u', $user->getName() ?? '', $initial) ? $initial[1] : '') ?>
              </div>
            <span><?= htmlspecialchars($user->getName() ?? '', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php endif; ?>
      </header>

      <main class="main">
        <?= $contentHTML ?>
      </main>
    </div>
  </div>
</body>
</html>
