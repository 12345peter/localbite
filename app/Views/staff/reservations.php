<?php use App\Core\View; ?>
<div class="page-title"><p class="eyebrow">RECEPCIÓ</p><h1>Foglalások kezelése</h1><p>A beérkező foglalási kérelmek áttekintése és státuszának módosítása.</p></div>
<div class="table-wrap"><table><thead><tr><th>Kód</th><th>Vendég</th><th>Időpont</th><th>Létszám</th><th>Asztal</th><th>Státusz</th><th>Művelet</th></tr></thead><tbody>
<?php foreach($reservations as $r): ?><tr><td><?= View::e($r['code']) ?></td><td><?= View::e($r['guest_name']) ?><small><?= View::e($r['guest_phone']) ?></small></td><td><?= View::e($r['reservation_date']) ?><small><?= substr(View::e($r['start_time']),0,5) ?></small></td><td><?= (int)$r['party_size'] ?> fő</td><td><?= View::e($r['table_label']) ?></td><td><span class="status <?= View::e($r['status']) ?>"><?= View::e($r['status']) ?></span></td><td>
<form method="post" action="<?= View::url('reservation/status') ?>" class="inline-actions"><?= $csrf ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><select name="status"><option value="accepted">Elfogad</option><option value="rejected">Elutasít</option><option value="cancelled">Lemond</option></select><button class="btn small">Mentés</button></form>
</td></tr><?php endforeach; ?>
<?php if(!$reservations): ?><tr><td colspan="7">Még nincs foglalás.</td></tr><?php endif; ?>
</tbody></table></div>
