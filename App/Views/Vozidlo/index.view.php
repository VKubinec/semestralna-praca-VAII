
<?php
/** @var \App\Models\Vozidlo[] $vozidla */
/** @var \Framework\Support\LinkGenerator $link */
?>
<section class="page-heading">
    <div>
        <h1>Moje vozidl&aacute;</h1>
        <p class="subtitle">Vozidl&aacute; na&#269;&iacute;tan&eacute; z datab&aacute;zy Va&iacute;&iacute;&#269;ka.</p>
    </div>
    <a class="btn btn-primary" href="<?= $link->url('vozidlo.create') ?>">+ Prida&#357; vozidlo</a>
</section>

<section class="panel vehicle-list-panel" aria-label="Zoznam vozidiel">
    <?php if (!$vozidla): ?>
        <p>Zatia&#318; nie s&uacute; ulo&#382;en&eacute; &#382;iadne vozidl&aacute;.</p>
    <?php else: ?>

        <div class="form-grid" style="margin-bottom: 18px;">
            <div class="form-field">
                <label for="vehicle-search">Vyhľadávanie</label>
                <input
                        id="vehicle-search"
                        type="search"
                        placeholder="Značka, model alebo EČV"
                >
            </div>

            <div class="form-field">
                <label for="vehicle-fuel">Druh paliva</label>
                <select id="vehicle-fuel">
                    <option value="">Všetky palivá</option>
                </select>
            </div>

            <div class="form-field">
                <label for="vehicle-sort">Zoradiť podľa</label>
                <select id="vehicle-sort">
                    <option value="name">Názov A–Z</option>
                    <option value="year-desc">Najnovší rok výroby</option>
                    <option value="year-asc">Najstarší rok výroby</option>
                    <option value="km-asc">Najmenej kilometrov</option>
                    <option value="km-desc">Najviac kilometrov</option>
                </select>
            </div>

            <div class="form-field" style="align-self: end;">
                <button
                        id="vehicle-reset"
                        class="btn"
                        type="button"
                >Vymazať filtre</button>
            </div>
        </div>

        <p id="vehicle-count" aria-live="polite"></p>
        <p id="vehicle-no-results" hidden>
            Žiadne vozidlá nezodpovedajú zadaným filtrom.
        </p>

        <div class="table-wrap">
            <table class="records-table" id="vehicle-table">
                <thead>
                <tr>
                    <th>Vozidlo</th>
                    <th>E&#268;V</th>
                    <th>Rok</th>
                    <th>Stav km</th>
                    <th>Palivo</th>
                    <th>Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($vozidla as $vozidlo): ?>
                    <tr
                            data-name="<?= htmlspecialchars($vozidlo->znacka . ' ' . $vozidlo->model, ENT_QUOTES, 'UTF-8') ?>"
                            data-ecv="<?= htmlspecialchars($vozidlo->ecv, ENT_QUOTES, 'UTF-8') ?>"
                            data-fuel="<?= htmlspecialchars($vozidlo->palivo, ENT_QUOTES, 'UTF-8') ?>"
                            data-year="<?= $vozidlo->rok_vyroby ?>"
                            data-km="<?= $vozidlo->stav_km ?>"
                    >
                        <td data-label="Vozidlo"><strong><?= htmlspecialchars($vozidlo->znacka . ' ' . $vozidlo->model, ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td data-label="E&#268;V"><?= htmlspecialchars($vozidlo->ecv, ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Rok"><?= $vozidlo->rok_vyroby ?></td>
                        <td data-label="Stav km"><?= number_format($vozidlo->stav_km, 0, ',', ' ') ?> km</td>
                        <td data-label="Palivo"><?= htmlspecialchars($vozidlo->palivo, ENT_QUOTES, 'UTF-8') ?></td>
                        <td data-label="Akcie">
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= $link->url('home.detail', ['id' => $vozidlo->id]) ?>">Detail</a>
                                <a class="btn btn-small" href="<?= $link->url('vozidlo.edit', ['id' => $vozidlo->id]) ?>">Upravi&#357;</a>
                                <form method="post" action="<?= $link->url('vozidlo.delete') ?>">
                                    <input type="hidden" name="id" value="<?= $vozidlo->id ?>">
                                    <button class="btn btn-small" type="submit">Odstr&aacute;ni&#357;</button>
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

<script src="<?= $link->asset('js/vozidla.js') ?>" defer></script>
