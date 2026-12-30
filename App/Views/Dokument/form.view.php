<?php
$h = static fn (mixed $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
?>
<section class="page-heading">
    <div>
        <h1>Nahrať dokument</h1>
        <p class="subtitle">Priraď faktúru, účtenku alebo iný doklad k vozidlu.</p>
    </div>
</section>
<?php if (!$vozidla): ?>
    <section class="panel form-panel">
        <p>Na nahratie dokumentu je potrebné najprv pridať vozidlo.</p>
        <a class="btn" href="<?= $link->url('vozidlo.create') ?>">Pridať vozidlo</a>
    </section>
<?php else: ?>
    <form class="panel form-panel" action="<?= $link->url('dokument.save') ?>" method="post" enctype="multipart/form-data">
        <?= \App\Security\Csrf::field() ?>
        <?php if ($error): ?>
            <p class="form-error" role="alert"><?= $h($error) ?></p>
        <?php endif; ?>
        <div class="form-grid">
            <div class="form-field">
                <label for="vozidlo_id">Vozidlo</label>
                <select id="vozidlo_id" name="vozidlo_id" required>
                    <?php foreach ($vozidla as $vozidlo): ?>
                        <option value="<?= $vozidlo->id ?>"<?= (string) $formValues['vozidlo_id'] === (string) $vozidlo->id ? ' selected' : '' ?>>
                            <?= $h($vozidlo->znacka . ' ' . $vozidlo->model . ' (' . $vozidlo->ecv . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="nazov">Názov dokumentu</label>
                <input id="nazov" name="nazov" type="text" maxlength="120" pattern=".*\S.*" required value="<?= $h($formValues['nazov']) ?>">
            </div>
            <div class="form-field">
                <label for="typ">Typ dokumentu</label>
                <select id="typ" name="typ" required>
                    <?php foreach ($typy as $typ): ?>
                        <option value="<?= $h($typ) ?>"<?= $formValues['typ'] === $typ ? ' selected' : '' ?>><?= $h($typ) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label for="subor">Súbor (PDF, JPG, PNG; max. 2 MB)</label>
                <input id="subor" name="subor" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-max-size="<?= $maxSize ?>" required>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn" href="<?= $link->url('dokument.index') ?>">Zrušiť</a>
            <button class="btn btn-primary" type="submit">Nahrať dokument</button>
        </div>
    </form>
    <script>
        const documentFile = document.getElementById('subor');
        documentFile.addEventListener('change', function () {
            const file = this.files[0];
            let error = '';
            if (file) {
                const name = file.name.toLowerCase();
                const validName = ['.pdf', '.jpg', '.jpeg', '.png'].some(ext => name.endsWith(ext));
                const validType = !file.type || ['application/pdf', 'image/jpeg', 'image/png'].includes(file.type);

                if (file.size < 1 || file.size > Number(this.dataset.maxSize)) {
                    error = 'Súbor musí mať veľkosť od 1 bajtu do 2 MB.';
                } else if (!validName || !validType) {
                    error = 'Povolené sú len súbory PDF, JPG a PNG.';
                }
            }
            this.setCustomValidity(error);
            this.reportValidity();
        });
    </script>
<?php endif; ?>
