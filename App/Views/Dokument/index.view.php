<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$nazvyVozidiel = [];

foreach ($vozidla as $vozidlo) {
    $nazvyVozidiel[$vozidlo->id] = $vozidlo->znacka . ' ' . $vozidlo->model . ' (' . $vozidlo->ecv . ')';
}
?>
    <section class="page-heading">
        <div>
            <h1>Dokumenty</h1>
            <p class="subtitle">Doklady a súbory priradené k evidovaným vozidlám.</p>
        </div>
        <?php if ($vozidla): ?>
            <a class="btn btn-primary" href="<?= $link->url('dokument.create', $vybraneVozidloId === null ? [] : ['vozidlo_id' => $vybraneVozidloId]) ?>">+ Nahrať dokument</a>
        <?php endif; ?>
    </section>

<?php if (!$vozidla): ?>
    <section class="panel vehicle-list-panel">
        <p>Najprv je potrebné vytvoriť vozidlo.</p>
        <a class="btn" href="<?= $link->url('vozidlo.create') ?>">Pridať vozidlo</a>
    </section>
<?php else: ?>
    <section class="panel vehicle-list-panel" aria-label="Zoznam dokumentov">
        <form method="get" class="form-grid" style="margin-bottom:20px">
            <input type="hidden" name="c" value="dokument">
            <div class="form-field">
                <label for="filter-vozidlo">Filtrovať podľa vozidla</label>
                <select id="filter-vozidlo" name="vozidlo_id">
                    <option value="">Všetky vozidlá</option>
                    <?php foreach ($vozidla as $vozidlo): ?>
                        <option value="<?= $vozidlo->id ?>"<?= $vybraneVozidloId === $vozidlo->id ? ' selected' : '' ?>>
                            <?= $h($nazvyVozidiel[$vozidlo->id]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions" style="margin:0;align-self:end;justify-content:flex-start">
                <button class="btn" type="submit">Filtrovať</button>
                <a class="btn" href="<?= $link->url('dokument.index') ?>">Všetky</a>
            </div>
        </form>

        <?php if (!$dokumenty): ?>
            <p>Zatiaľ nie sú evidované žiadne dokumenty.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="records-table">
                    <thead>
                    <tr>
                        <th>Dokument</th>
                        <th>Vozidlo</th>
                        <th>Typ</th>
                        <th>Dátum</th>
                        <th>Veľkosť</th>
                        <th>Akcie</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($dokumenty as $dokument): ?>
                        <tr>
                            <td data-label="Dokument"><strong><?= $h($dokument['nazov']) ?></strong></td>
                            <td data-label="Vozidlo">
                                <a href="<?= $link->url('home.detail', ['id' => $dokument['vozidlo_id']]) ?>">
                                    <?= $h($nazvyVozidiel[$dokument['vozidlo_id']] ?? 'Neznáme vozidlo') ?>
                                </a>
                            </td>
                            <td data-label="Typ"><?= $h($dokument['typ']) ?></td>
                            <td data-label="Dátum"><?= date('d. m. Y', strtotime($dokument['datum_nahratia'])) ?></td>
                            <td data-label="Veľkosť"><?= number_format($dokument['velkost'] / 1024, 1, ',', ' ') ?> kB</td>
                            <td data-label="Akcie">
                                <div class="row-actions">
                                    <a class="btn btn-small" href="<?= $link->url('dokument.download', ['id' => $dokument['id']]) ?>">Stiahnuť</a>
                                    <form action="<?= $link->url('dokument.delete') ?>" method="post">
                                        <?= \App\Security\Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= $h($dokument['id']) ?>">
                                        <button class="btn btn-small" type="submit">Odstrániť</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>