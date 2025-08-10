<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<nav class="navbar navbar-expand-lg shadow-sm" style="background: linear-gradient(90deg, #f5945c, #fec76f);">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="<?= htmlspecialchars($BASE_URL . '/public/index.php') ?>">YourBrand</a>

    <div class="ms-auto">
      <?php if (!empty($_SESSION['admin_logged_in'])): ?>
        <a href="<?= htmlspecialchars($BASE_URL . '/admin/send_newsletter.php') ?>" class="btn btn-outline-light btn-sm me-2">Admin</a>
        <a href="<?= htmlspecialchars($BASE_URL . '/admin/logout.php') ?>" class="btn btn-danger btn-sm">Logout</a>
      <?php else: ?>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#subscribeModal">Subscribe</button>
      <?php endif; ?>
    </div>
  </div>
</nav>
