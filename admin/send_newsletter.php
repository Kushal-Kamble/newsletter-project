<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/mailer.php';

$statusMsg = '';
$sent = $failed = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $link = trim($_POST['link'] ?? '');

    $htmlTemplate = function($title, $content, $image, $link){
        $btn = $link ? "<p style='margin-top:12px'><a href='".htmlspecialchars($link)."' style='display:inline-block;padding:10px 14px;border-radius:6px;background:#ff9f43;color:#fff;text-decoration:none'>Read More</a></p>" : '';
        $imgTag = $image ? "<img src='".htmlspecialchars($image)."' style='max-width:100%;border-radius:8px;margin-top:10px' alt=''>" : '';
        return "<div style='font-family:Arial,sans-serif;'>
            <h2 style='color:#f5945c'>" . htmlspecialchars($title) . "</h2>
            <div>" . $content . "</div>
            {$imgTag}
            {$btn}
            <hr>
            <p style='font-size:12px;color:#666'>If you wish to unsubscribe <a href='".htmlspecialchars($GLOBALS['BASE_URL'] . "/public/unsubscribe.php?email=") . "'>click here</a></p>
        </div>";
    };

    $res = $conn->query("SELECT name,email FROM subscribers WHERE status=1");
    while ($row = $res->fetch_assoc()) {
        // personalize unsubscribe link per recipient
        $unsubscribe = $BASE_URL . '/public/unsubscribe.php?email=' . urlencode($row['email']);
        $finalHtml = str_replace(
            htmlspecialchars($GLOBALS['BASE_URL'] . "/public/unsubscribe.php?email="),
            $unsubscribe,
            $htmlTemplate($title, $content, $image, $link)
        );

        $ok = sendMailHTML($row['email'], $row['name'], $title, $finalHtml);
        if ($ok) $sent++; else $failed++;
        // gentle throttle
        usleep(150000); // 0.15s
    }

    $statusMsg = "<div class='alert alert-success'>Done. Sent: $sent, Failed: $failed</div>";
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Send Newsletter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= htmlspecialchars($BASE_URL . '/assets/css/styles.css') ?>">
</head>
<body>
<?php include __DIR__ . '/../inc/header.php'; ?>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 style="color:var(--brand1)">Send Newsletter</h3>
    <div>
      <span class="me-2">Logged in as <?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
      <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
    </div>
  </div>

  <?= $statusMsg ?>

  <form method="post">
    <div class="mb-3">
      <label>Title</label>
      <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>HTML Content (you can paste HTML)</label>
      <textarea name="content" rows="6" class="form-control" placeholder="Write HTML content here" required></textarea>
    </div>
    <div class="row g-3">
      <div class="col-md-6 mb-3"><label>Image URL</label><input name="image" class="form-control" placeholder="https://..."></div>
      <div class="col-md-6 mb-3"><label>CTA Link (optional)</label><input name="link" class="form-control" placeholder="https://..."></div>
    </div>
    <button class="btn btn-primary">Send to all subscribers</button>
  </form>
</div>
</body>
</html>
