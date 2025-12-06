<?php if (empty($requisitos)): ?>
  <p>Este Serviço não tem nunhum requisito especifico</p>
<?php else: ?>
  <?php foreach ($requisitos as $requisito): ?>
  <?php endforeach; ?>
<?php endif; ?>