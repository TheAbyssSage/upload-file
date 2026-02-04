<?php
session_start();

// If no pic in session, send them back to upload
if (!isset($_SESSION['profile_pic'])) {
    header('Location: upload.html');
    exit;
}

$image_path = __DIR__ . '/uploads/' . $_SESSION['profile_pic'];

// Extra safety: confirm the file actually exists on disk
if (!file_exists($image_path)) {
    unset($_SESSION['profile_pic']);
    die("Image file is missing from disk. Someone stole it.");
}

// Use file_get_contents to read the image and encode it as Base64
// This way we embed it directly in the HTML — no extra request needed
$image_data = file_get_contents($image_path);
$base64     = base64_encode($image_data);
$mime       = (new finfo(FILEINFO_MIME_TYPE))->file($image_path);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Profile Pic</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 60px 20px;
            background: #f4f4f4;
        }

        .card {
            display: inline-block;
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        img {
            max-width: 250px;
            border-radius: 50%;
            border: 4px solid #4CAF50;
        }

        a {
            display: inline-block;
            margin-top: 24px;
            color: #fff;
            background: #333;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        a:hover {
            background: #555;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Your profile pic 🎉</h1>
        <p>Loaded from session + disk using <code>file_get_contents()</code></p>

        <!-- Image embedded as Base64 — no separate file URL needed -->
        <br>
        <img src="data:<?php echo $mime ?>;base64,<?= $base64 ?>" alt="Profile Picture">

        <br>
        <a href="upload.html">Upload a different one</a>
    </div>
</body>

</html>