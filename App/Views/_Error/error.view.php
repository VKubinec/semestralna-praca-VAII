<?php

 
 
 


$view->setLayout(null);
?>
<h1><?= $exception->getCode() . " - " . $exception->getMessage() ?></h1>
<?php if ($showDetail): ?>
    <pre><?= htmlspecialchars($exception->getTraceAsString(), ENT_QUOTES, 'UTF-8') ?></pre>
<?php endif; ?>
