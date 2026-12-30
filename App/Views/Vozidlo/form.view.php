<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
    <div>
        <h1><?= $editing ? 'Upraviť vozidlo' : 'Pridať vozidlo' ?></h1>
        <p class="subtitle">Vyplň základné údaje vozidla.</p>
    </div>
</section>

<form class="panel form-panel" action="<?= $link->url('vozidlo.save') ?>" method="post">
    <?= \App\Security\Csrf::field() ?>
    <input type="hidden" name="id" value="<?= $h($formValues['id']) ?>">
    <?php if ($error): ?>
        <p class="form-error" role="alert"><?= $h($error) ?></p>
    <?php endif; ?>

    <div class="form-grid">
        <div class="form-field">
            <label for="znacka">Značka</label>
            <input id="znacka" name="znacka" type="text" value="<?= $h($formValues['znacka']) ?>" maxlength="80" pattern=".*\S.*" required>
        </div>
        <div class="form-field">
            <label for="model">Model</label>
            <input id="model" name="model" type="text" value="<?= $h($formValues['model']) ?>" maxlength="80" pattern=".*\S.*" required>
        </div>
        <div class="form-field">
            <label for="rok_vyroby">Rok výroby</label>
            <input id="rok_vyroby" name="rok_vyroby" type="number" value="<?= $h($formValues['rok_vyroby']) ?>" min="1900" max="<?= date('Y') + 1 ?>" required>
        </div>
        <div class="form-field">
            <label for="ecv">Evidenčné číslo</label>
            <input id="ecv" name="ecv" type="text" value="<?= $h($formValues['ecv']) ?>" maxlength="16" pattern=".*\S.*" required>
        </div>
        <div class="form-field">
            <label for="vin">VIN (nepovinné)</label>
            <input id="vin" name="vin" type="text" value="<?= $h($formValues['vin']) ?>" maxlength="17" pattern="[A-HJ-NPR-Za-hj-npr-z0-9]{17}" title="17 znakov VIN bez I, O a Q">
        </div>
        <div class="form-field">
            <label for="palivo">Druh paliva</label>
            <select id="palivo" name="palivo" required>
                <?php foreach (['Benzin' => 'Benzín', 'Diesel' => 'Diesel', 'Hybrid' => 'Hybrid', 'Elektrina' => 'Elektrina', 'LPG' => 'LPG'] as $value => $caption): ?>
                    <option value="<?= $value ?>"<?= $formValues['palivo'] === $value ? ' selected' : '' ?>><?= $caption ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-field">
            <label for="stav_km">Stav kilometrov</label>
            <input id="stav_km" name="stav_km" type="number" value="<?= $h($formValues['stav_km']) ?>" min="0" max="9999999" required>
        </div>
        <div class="form-field">
            <label for="stk_do">STK platná do</label>
            <input id="stk_do" name="stk_do" type="date" min="1000-01-01" max="9999-12-31" value="<?= $h($formValues['stk_do']) ?>">
        </div>
        <div class="form-field">
            <label for="ek_do">EK platná do</label>
            <input id="ek_do" name="ek_do" type="date" min="1000-01-01" max="9999-12-31" value="<?= $h($formValues['ek_do']) ?>">
        </div>
        <div class="form-field">
            <label for="servis_do">Plánovaný servis</label>
            <input id="servis_do" name="servis_do" type="date" min="1000-01-01" max="9999-12-31" value="<?= $h($formValues['servis_do']) ?>">
        </div>
    </div>

    <div class="form-actions">
        <a class="btn" href="<?= $link->url('vozidlo.index') ?>">Zrušiť</a>
        <button type="submit" class="btn btn-primary">Uložiť vozidlo</button>
    </div>
</form>
