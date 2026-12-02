<?php use App\Core\View; ?>
<section class="narrow"><div class="page-title"><p class="eyebrow">MUNKATÁRSAKNAK</p><h1>Bejelentkezés</h1><p>A belső felület eléréséhez add meg a fiókadataidat.</p></div>
<form class="form-card" method="post" action="<?= View::url('login') ?>"><?= $csrf ?>
<label>E-mail cím<input type="email" name="email" required autocomplete="username"></label>
<label>Jelszó<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn" type="submit">Belépés</button></form></section>
