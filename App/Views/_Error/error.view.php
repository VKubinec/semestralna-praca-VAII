<?php
$view->setLayout(null);
?>
<h1><?= htmlspecialchars($exception->getCode() . ' - ' . $exception->getMessage(), ENT_QUOTES, 'UTF-8') ?></h1>
<?php if ($showDetail): ?>
    <pre><?= htmlspecialchars($exception->getTraceAsString(), ENT_QUOTES, 'UTF-8') ?></pre>
<?php endif; ?>
