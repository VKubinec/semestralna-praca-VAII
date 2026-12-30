<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$formatDate = static fn (?string $date): string => $date ? date('d. m. Y', strtotime($date)) : '-';
?>
<section class="detail-heading">
    <div>
        <p class="breadcrumb"><a href="<?= $link->url('vozidlo.index') ?>">Moje vozidlá</a> / <?= $h($vozidlo->znacka . ' ' . $vozidlo->model) ?></p>
        <h1><?= $h($vozidlo->znacka . ' ' . $vozidlo->model) ?></h1>
        <p class="meta"><?= $h($vozidlo->ecv) ?> &nbsp;&bull;&nbsp; <?= $vozidlo->rok_vyroby ?> &nbsp;&bull;&nbsp; <?= $h($vozidlo->palivo) ?></p>
    </div>
    <div class="btn-row">
        <a class="btn" href="<?= $link->url('vozidlo.edit', ['id' => $vozidlo->id]) ?>">Upraviť</a>
        <form method="post" action="<?= $link->url('vozidlo.delete') ?>">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="id" value="<?= $vozidlo->id ?>">
            <button class="btn" type="submit">Odstrániť</button>
        </form>
    </div>
</section>

<section class="panel vehicle-card" aria-label="Základné údaje vozidla">
    <div class="vehicle-image" aria-hidden="true">
        <svg class="car-icon" viewBox="0 0 120 60" xmlns="http://www.w3.org/2000/svg">
            <path d="M13 39h11l13-18h42l14 18h14" fill="none" stroke="currentColor" stroke-width="2"/>
            <path d="M24 39h69" fill="none" stroke="currentColor" stroke-width="2"/>
            <circle cx="34" cy="43" r="7" fill="white" stroke="currentColor" stroke-width="2"/>
            <circle cx="85" cy="43" r="7" fill="white" stroke="currentColor" stroke-width="2"/>
        </svg>
    </div>
    <div><span class="info-label">VIN</span><span class="info-value"><?= $h($vozidlo->vin ?: '-') ?></span></div>
    <div><span class="info-label">Stav km</span><span class="info-value"><?= number_format($vozidlo->stav_km, 0, ',', ' ') ?> km</span></div>
    <div><span class="info-label">STK do</span><span class="info-value"><?= $formatDate($vozidlo->stk_do) ?></span></div>
    <div><span class="info-label">EK do</span><span class="info-value"><?= $formatDate($vozidlo->ek_do) ?></span></div>
    <div><span class="info-label">Plánovaný servis</span><span class="info-value"><?= $formatDate($vozidlo->servis_do) ?></span></div>
</section>

<section class="stat-grid" aria-label="Súhrn vozidla">
    <article class="panel stat-card"><span class="muted">Servisné náklady</span><strong><?= number_format($servisneNaklady, 2, ',', ' ') ?> €</strong></article>
    <article class="panel stat-card"><span class="muted">Náklady na palivo</span><strong><?= number_format($palivoveNaklady, 2, ',', ' ') ?> €</strong></article>
    <article class="panel stat-card"><span class="muted">Celkové náklady</span><strong><?= number_format($servisneNaklady + $palivoveNaklady, 2, ',', ' ') ?> €</strong></article>
    <article class="panel stat-card"><span class="muted">Počet záznamov</span><strong><?= count($servisneZaznamy) + count($tankovania) ?></strong></article>
</section>

<section class="detail-grid">
    <article class="panel history-panel">
        <h2 class="panel-title">História vozidla</h2>
        <p class="demo-note">Počet servisných záznamov: <?= count($servisneZaznamy) ?> · Náklady: <?= number_format($servisneNaklady, 2, ',', ' ') ?> €</p>
        <div class="history-toolbar">
            <div class="tabs" aria-label="Typ histórie">
                <a class="btn tab active" href="<?= $link->url('servis.index', ['vozidlo_id' => $vozidlo->id]) ?>">Servis</a>
                <a class="btn tab" href="<?= $link->url('tankovanie.index', ['vozidlo_id' => $vozidlo->id]) ?>">Tankovania</a>
                <a class="btn tab" href="<?= $link->url('dokument.index', ['vozidlo_id' => $vozidlo->id]) ?>">Dokumenty</a>
            </div>
            <a class="btn btn-primary" href="<?= $link->url('servis.create', ['vozidlo_id' => $vozidlo->id]) ?>">+ Pridať servis</a>
        </div>
        <?php if (!$servisneZaznamy): ?>
            <p>Zatiaľ nie sú evidované žiadne servisné záznamy pre toto vozidlo.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Úkon</th><th>Dátum</th><th>Stav km</th><th>Cena</th></tr></thead>
                    <tbody>
                    <?php foreach ($servisneZaznamy as $zaznam): ?>
                        <tr>
                            <td><a href="<?= $link->url('servis.edit', ['id' => $zaznam->id]) ?>"><?= $h($zaznam->nazov_ukonu) ?></a></td>
                            <td><?= $formatDate($zaznam->datum_servisu) ?></td>
                            <td><?= number_format($zaznam->stav_km, 0, ',', ' ') ?></td>
                            <td><?= number_format((float) $zaznam->cena, 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>

    <aside class="panel side-panel">
        <section class="side-section">
            <h2 class="panel-title">Nadchádzajúce termíny</h2>
            <div class="deadline-list">
                <div class="deadline-item"><strong>Plánovaný servis</strong><span><?= $formatDate($vozidlo->servis_do) ?></span></div>
                <div class="deadline-item"><strong>STK</strong><span><?= $formatDate($vozidlo->stk_do) ?></span></div>
                <div class="deadline-item"><strong>EK</strong><span><?= $formatDate($vozidlo->ek_do) ?></span></div>
            </div>
        </section>
        <section class="side-section">
            <h3>Dokumenty</h3>
            <a class="btn" href="<?= $link->url('dokument.index', ['vozidlo_id' => $vozidlo->id]) ?>">Zobraziť dokumenty</a>
        </section>
    </aside>
</section>

<section class="panel vehicle-list-panel fuel-history" aria-label="Tankovania vozidla">
    <div class="page-heading">
        <div>
            <h2>Tankovania vozidla</h2>
            <p class="subtitle"><?= count($tankovania) ?> záznamov · <?= number_format($palivoveNaklady, 2, ',', ' ') ?> €</p>
        </div>
        <a class="btn btn-primary" href="<?= $link->url('tankovanie.create', ['vozidlo_id' => $vozidlo->id]) ?>">+ Pridať tankovanie</a>
    </div>
    <?php if (!$tankovania): ?>
        <p>Zatiaľ nie sú evidované žiadne tankovania tohto vozidla.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="records-table">
                <thead><tr><th>Dátum</th><th>Množstvo</th><th>Cena/l</th><th>Spolu</th><th>Stav km</th></tr></thead>
                <tbody>
                <?php foreach ($tankovania as $item): ?>
                    <tr>
                        <td data-label="Dátum"><a href="<?= $link->url('tankovanie.edit', ['id' => $item->id]) ?>"><?= $formatDate($item->datum_tankovania) ?></a></td>
                        <td data-label="Množstvo"><?= number_format((float) $item->mnozstvo_l, 2, ',', ' ') ?> l</td>
                        <td data-label="Cena/l"><?= number_format((float) $item->cena_za_liter, 3, ',', ' ') ?> €</td>
                        <td data-label="Spolu"><?= number_format((float) $item->mnozstvo_l * (float) $item->cena_za_liter, 2, ',', ' ') ?> €</td>
                        <td data-label="Stav km"><?= number_format($item->stav_km, 0, ',', ' ') ?> km</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
