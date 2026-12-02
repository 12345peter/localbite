<?php use App\Core\View; ?>
<div class="page-title"><p class="eyebrow">BELSŐ RENDSZER</p><h1>Szia, <?= View::e($user['name']) ?>!</h1><p>Válaszd ki a feladatodhoz tartozó felületet.</p></div>
<div class="dashboard-grid">
<?php if(in_array($user['role'],['admin','reception'],true)): ?><a class="dash-card" href="<?= View::url('reservations') ?>"><span>📅</span><h2>Foglalások</h2><p>Naptár és foglalási kérelmek kezelése.</p></a><?php endif; ?>
<?php if(in_array($user['role'],['admin','kitchen'],true)): ?><a class="dash-card" href="<?= View::url('kitchen') ?>"><span>👨‍🍳</span><h2>Konyhai rendelések</h2><p>Előrendelések és teljesítési állapotok.</p></a><?php endif; ?>
<?php if($user['role']==='admin'): ?><a class="dash-card" href="<?= View::url('admin/menu') ?>"><span>🥘</span><h2>Menükezelés</h2><p>Napi kínálat feltöltése és módosítása.</p></a><?php endif; ?>
</div>
