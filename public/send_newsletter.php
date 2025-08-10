<?php
include "../config.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title   = $_POST['title'];
    $content = $_POST['content'];
    $image   = $_POST['image'];
    $link    = $_POST['link'];

    // Fetch all subscribers
    $result = mysqli_query($conn, "SELECT name,email FROM subscribers WHERE status=1");

    if (mysqli_num_rows($result) > 0) {
        require_once "../PHPMailer/PHPMailerAutoload.php";

        while ($row = mysqli_fetch_assoc($result)) {
            $mail = new PHPMailer();
            $mail->isMail(); // Use PHP mail() function
            $mail->SetFrom($mailConfig['from_email'], $mailConfig['from_name']);
            $mail->AddAddress($row['email'], $row['name']);
            $mail->Subject = $title;
            $mail->isHTML(true);
            $mail->Body = "
                <div style='font-family:Arial,sans-serif;'>
                    <h2 style='color:#f5945c;'>{$title}</h2>
                    <p>{$content}</p>
                    <img src='{$image}' alt='Newsletter Image' style='max-width:100%; border-radius:8px;'>
                    <p><a href='{$link}' style='display:inline-block; background:#ff9f43; color:#fff; padding:10px 15px; text-decoration:none; border-radius:5px;'>Read More</a></p>
                </div>
            ";
            $mail->send();
        }
        $message = "<div class='alert alert-success'>Newsletter sent to all subscribers!</div>";
    } else {
        $message = "<div class='alert alert-warning'>No subscribers found.</div>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Send Newsletter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    :root {
      --brand1: #f5945c;
      --brand2: #fec76f;
      --brand3: #ffffff;
      --brand4: #ff9f43;
    }
    .btn-primary {
      background: linear-gradient(90deg, var(--brand1), var(--brand4));
      border: none;
    }
    .btn-primary:hover {
      opacity: 0.9;
    }
</style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="mb-4" style="color: var(--brand1);">📨 Send Newsletter</h1>
    <?= $message ?>
    <form method="post">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <label>Image URL</label>
            <input type="url" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label>Link</label>
            <input type="url" name="link" class="form-control">
        </div>
        <button class="btn btn-primary w-100">Send Newsletter</button>
    </form>
</div>

</body>
</html>
