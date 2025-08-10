<?php
require __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>YourBrand — Newsletter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= htmlspecialchars($BASE_URL . '/assets/css/styles.css') ?>">
</head>
<body>
<?php include __DIR__ . '/../inc/header.php'; ?>

<section class="hero text-center">
  <div class="container">
    <h1 class="display-5 fw-bold">Stay ahead — weekly tech & AI updates</h1>
    <p class="lead">Curated AI tools, product updates, and short reads — delivered weekly.</p>
    <div class="mt-4">
      <button class="btn btn-primary btn-lg me-2" data-bs-toggle="modal" data-bs-target="#aiToolsModal">New AI Tools — This Week</button>
      <a href="#trending" class="btn btn-outline-primary btn-lg">Trending Technology</a>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card p-4 newsletter-preview">
          <h3>Feature: AI Tool of the Week</h3>
          <p>We pick one tool and explain why it matters for creators & devs.</p>
          <img src="<?= htmlspecialchars($BASE_URL . '/assets/images/banner.jpg') ?>" class="img-fluid rounded mb-3" alt="banner">
          <a href="#" class="btn btn-primary">Read Full Story</a>
        </div>

        <div id="trending" class="mt-4">
          <h4 class="mt-4">🔥 Trending Technology</h4>
          <ul class="list-group mt-2">
            <li class="list-group-item">Generative AI — multimodal models</li>
            <li class="list-group-item">TinyML on edge devices</li>
            <li class="list-group-item">Larger LLMs optimization</li>
            <li class="list-group-item">AR for remote collaboration</li>
          </ul>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card p-3">
          <h5>Why subscribe?</h5>
          <p class="small">Short, curated, practical. No spam.</p>
          <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#subscribeModal">Subscribe — Free</button>
        </div>

        <div class="card p-3 mt-3">
          <h6>Newsletter preview</h6>
          <p class="small text-muted">How our email looks in inbox — image, short text and CTA.</p>
          <img src="<?= htmlspecialchars($BASE_URL . '/assets/images/banner.jpg') ?>" class="img-fluid rounded" alt="preview">
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>

<!-- Subscribe Modal -->
<div class="modal fade" id="subscribeModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content border-0 rounded-3 shadow">
      <div class="modal-header" style="background: var(--brand1);">
        <h5 class="modal-title text-white">Subscribe</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="<?= htmlspecialchars($BASE_URL . '/public/subscribe.php') ?>" method="post">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" />
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" required class="form-control" />
          </div>
          <button class="btn btn-primary w-100">Subscribe</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- AI Tools Modal -->
<div class="modal fade" id="aiToolsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 rounded-3 shadow">
      <div class="modal-header" style="background: var(--accent);">
        <h5 class="modal-title text-white">New AI Tools — This Week</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <h6>Tool A</h6>
            <p>Short description + 1 sentence why it's useful.</p>
            <a href="#" class="small">Read more →</a>
          </div>
          <div class="col-md-6">
            <h6>Tool B</h6>
            <p>Short description.</p>
            <a href="#" class="small">Read more →</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<!-- https://chatgpt.com/c/6898d158-93e0-8331-8021-0f6530236c89 -->
