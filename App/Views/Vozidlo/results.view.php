<?php
if ($partial) {
    $view->setLayout(null);
}
?>
<div id="vehicle-results">
    <p id="vehicle-count" aria-live="polite">Zobrazených <?= count($vozidla) ?> z <?= $total ?> vozidiel</p>
    <p id="vehicle-no-results"<?= $vozidla ? ' hidden' : '' ?>>
        <?= $total === 0 ? 'Zatiaľ nie sú uložené žiadne vozidlá.' : 'Žiadne vozidlá nezodpovedajú zadaným filtrom.' ?>
    </p>

    <div class="table-wrap"<?= $vozidla ? '' : ' hidden' ?>>
        <table class="records-table" id="vehicle-table">
            <thead>
            <tr>
                <th>Vozidlo</th>
                <th>EČV</th>
                <th>Rok</th>
                <th>Stav km</th>
                <th>Palivo</th>
                <th>Akcie</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($vozidla as $vozidlo): ?>
                <tr>
                    <td data-label="Vozidlo"><strong><?= htmlspecialchars($vozidlo->znacka . ' ' . $vozidlo->model, ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td data-label="EČV"><?= htmlspecialchars($vozidlo->ecv, ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-label="Rok"><?= $vozidlo->rok_vyroby ?></td>
                    <td data-label="Stav km"><?= number_format($vozidlo->stav_km, 0, ',', ' ') ?> km</td>
                    <td data-label="Palivo"><?= htmlspecialchars($vozidlo->palivo, ENT_QUOTES, 'UTF-8') ?></td>
                    <td data-label="Akcie">
                        <div class="row-actions">
                            <a class="btn btn-small" href="<?= $link->url('home.detail', ['id' => $vozidlo->id]) ?>">Detail</a>
                            <a class="btn btn-small" href="<?= $link->url('vozidlo.edit', ['id' => $vozidlo->id]) ?>">Upraviť</a>
                            <form method="post" action="<?= $link->url('vozidlo.delete') ?>">
                                <?= \App\Security\Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $vozidlo->id ?>">
                                <button class="btn btn-small" type="submit">Odstrániť</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
