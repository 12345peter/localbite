<?php use App\Core\View; ?>
<div class="page-title"><p class="eyebrow">ASZTALFOGLALÁS</p><h1>Tervezd meg az érkezésed</h1><p>Válaszd ki az időpontot, az asztalt és akár a menüt is előre.</p></div>
<form class="form-card" method="post" action="<?= View::url('reservation') ?>">
<?= $csrf ?>
<h2>Foglalási adatok</h2>
<div class="form-grid">
<label>Teljes név<input name="guest_name" required maxlength="120"></label>
<label>E-mail cím<input type="email" name="guest_email" required maxlength="190"></label>
<label>Telefonszám<input name="guest_phone" required maxlength="40"></label>
<label>Dátum<input type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" required></label>
<label>Érkezés időpontja<input type="time" name="start_time" min="10:00" max="22:00" required></label>
<label>Vendégek száma<select name="party_size"><?php for($i=1;$i<=12;$i++): ?><option value="<?= $i ?>"><?= $i ?> fő</option><?php endfor; ?></select></label>
<label class="full">Asztal<select name="table_id" required><option value="">Válassz asztalt</option><?php foreach($tables as $table): ?><option value="<?= (int)$table['id'] ?>"><?= View::e($table['label']) ?> – <?= (int)$table['capacity'] ?> fő</option><?php endforeach; ?></select></label>
<label class="full">Megjegyzés<textarea name="note" rows="3" maxlength="1000" placeholder="Pl. etetőszék, allergia, külön kérés…"></textarea></label>
</div>
<h2>Menü előrendelése <small>(nem kötelező)</small></h2>
<div class="order-options">
<?php foreach($menu as $item): ?>
<label class="order-option"><input type="checkbox" name="menu[]" value="<?= (int)$item['id'] ?>"><span><b><?= View::e($item['name']) ?></b><small><?= View::e($item['description']) ?></small></span><strong><?= number_format((int)$item['price'],0,',',' ') ?> Ft</strong><input class="qty" type="number" min="1" max="20" name="quantity[<?= (int)$item['id'] ?>]" value="1" aria-label="Mennyiség"></label>
<?php endforeach; ?>
<?php if (!$menu): ?><p>Jelenleg nincs előrendelhető menü.</p><?php endif; ?>
</div>
<p class="hint">A foglalás beküldés után függőben státuszba kerül, a recepció jóváhagyása szükséges.</p>
<button class="btn" type="submit">Foglalás és előrendelés beküldése</button>
</form>
