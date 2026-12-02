<?php use App\Core\View; ?>
<section class="hero">
  <div>
    <p class="eyebrow">HELYI ÉTTERMEK · EGYSZERŰEN</p>
    <h1>Foglalj asztalt.<br><em>Érkezz felkészülten.</em></h1>
    <p class="lead">Nézd meg a napi kínálatot, foglalj asztalt, és válaszd ki előre, mit szeretnél enni.</p>
    <a class="btn" href="<?= View::url('reservation') ?>">Asztalfoglalás indítása</a>
  </div>
  <div class="hero-card"><div class="plate">🍽️</div><strong>Mai ajánlataink</strong><p>Friss fogások, kényelmes foglalás.</p></div>
</section>
<section class="section-head"><div><p class="eyebrow">FRISSEN KÉSZÜL</p><h2>Aktuális kínálat</h2></div><a href="<?= View::url('reservation') ?>">Előrendelés →</a></section>
<div class="menu-grid">
<?php if (!$menu): ?><p>Még nincs aktív menüelem. Hamarosan feltöltjük a kínálatot.</p><?php endif; ?>
<?php foreach ($menu as $item): ?>
  <article class="menu-card"><div class="food-icon">🥗</div><div><h3><?= View::e($item['name']) ?></h3><p><?= View::e($item['description']) ?></p><strong><?= number_format((int)$item['price'],0,',',' ') ?> Ft</strong></div></article>
<?php endforeach; ?>
</div>
