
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
        <form id="vehicle-filters" method="get" action="<?= $link->url('vozidlo.index') ?>" class="form-grid" style="margin-bottom: 18px;">
            <input type="hidden" name="c" value="vozidlo">
            <div class="form-field">
                <label for="vehicle-search">Vyhľadávanie</label>
                <input
                        id="vehicle-search"
                        name="q"
                        type="search"
                        maxlength="160"
                        value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Značka, model alebo EČV"
                >
            </div>

            <div class="form-field">
                <label for="vehicle-fuel">Druh paliva</label>
                <select id="vehicle-fuel" name="fuel">
                    <option value="">Všetky palivá</option>
                    <?php foreach ($fuels as $option): ?>
                        <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"<?= $fuel === $option ? ' selected' : '' ?>><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="vehicle-sort">Zoradiť podľa</label>
                <select id="vehicle-sort" name="sort">
                    <option value="name"<?= $sort === 'name' ? ' selected' : '' ?>>Názov A–Z</option>
                    <option value="year-desc"<?= $sort === 'year-desc' ? ' selected' : '' ?>>Najnovší rok výroby</option>
                    <option value="year-asc"<?= $sort === 'year-asc' ? ' selected' : '' ?>>Najstarší rok výroby</option>
                    <option value="km-asc"<?= $sort === 'km-asc' ? ' selected' : '' ?>>Najmenej kilometrov</option>
                    <option value="km-desc"<?= $sort === 'km-desc' ? ' selected' : '' ?>>Najviac kilometrov</option>
                </select>
            </div>

            <div class="form-field" style="align-self: end;">
                <a id="vehicle-reset" class="btn" href="<?= $link->url('vozidlo.index') ?>">Vymazať filtre</a>
                <noscript><button class="btn" type="submit">Filtrovať</button></noscript>
            </div>
        </form>
        <p id="vehicle-filter-error" class="form-error" role="alert" hidden></p>
        <?php require __DIR__ . '/results.view.php'; ?>
</section>

<script src="<?= $link->asset('js/vozidla.js') ?>" defer></script>
