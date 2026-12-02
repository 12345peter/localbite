<?php use App\Core\View; use App\Core\Auth; ?>
<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($title ?? 'LocalBite') ?></title>
  <link rel="stylesheet" href="<?= View::url('assets/style.css') ?>">
  <script defer src="<?= View::url('assets/app.js') ?>"></script>
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= View::url('') ?>">Local<span>Bite</span></a>
  <nav>
    <a href="<?= View::url('') ?>">Kezdőlap</a>
    <a href="<?= View::url('reservation') ?>">Asztalfoglalás</a>
    <?php if (Auth::check()): ?>
      <a href="<?= View::url('staff') ?>">Munkatársi felület</a>
      <form class="inline" method="post" action="<?= View::url('logout') ?>">
        <input type="hidden" name="_csrf" value="<?= View::e($_SESSION['_csrf'] ?? '') ?>">
        <button class="nav-button">Kilépés</button>
      </form>
    <?php else: ?>
      <a href="<?= View::url('login') ?>">Munkatársi belépés</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
  <?php if (!empty($_SESSION['flash'])): $flash=$_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert <?= View::e($flash['type']) ?>"><?= View::e($flash['message']) ?></div>
  <?php endif; ?>
  <?= $content ?>
</main>
<footer><span>LocalBite</span> · Helyi ízek, egyszerű foglalás</footer>
</body>
</html>
