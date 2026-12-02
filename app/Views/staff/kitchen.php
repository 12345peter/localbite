<?php use App\Core\View; ?>
<div class="page-title"><p class="eyebrow">KONYHA</p><h1>Előrendelések</h1><p>Az érkező vendégek előre leadott rendelései.</p></div>
<div class="table-wrap"><table><thead><tr><th>Foglalási kód</th><th>Vendég</th><th>Érkezés</th><th>Tételek</th><th>Státusz</th><th>Művelet</th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr><td><?= View::e($o['code']) ?></td><td><?= View::e($o['guest_name']) ?></td><td><?= View::e($o['reservation_date']) ?> <?= substr(View::e($o['start_time']),0,5) ?></td><td><?= View::e($o['items']) ?></td><td><span class="status <?= View::e($o['status']) ?>"><?= View::e($o['status']) ?></span></td><td><form method="post" action="<?= View::url('order/status') ?>" class="inline-actions"><?= $csrf ?><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><select name="status"><option value="accepted">Elfogadva</option><option value="preparing">Készül</option><option value="completed">Teljesítve</option></select><button class="btn small">Mentés</button></form></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="6">Még nincs előrendelés.</td></tr><?php endif; ?>
</tbody></table></div>
