<?php
session_start();

// ─── Config ──────────────────────────────────────────────────────────────────
$upload_dir = __DIR__ . '/uploads/';
$max_size   = 2 * 1024 * 1024;                          // 2MB
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$allowed_ext   = ['jpg', 'jpeg', 'png', 'gif'];

// ─── 1. Did a file show up? ──────────────────────────────────────────────────
if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
    die("Upload failed or no file selected.");
}

// ─── 2. Size check ──────────────────────────────────────────────────────────
if ($_FILES['profile_pic']['size'] > $max_size) {
    die("File is too large. Max 2MB, you absolute unit.");
}

// ─── 3. Real MIME type check ─────────────────────────────────────────────────
$finfo     = new finfo(FILEINFO_MIME_TYPE);
$real_type = $finfo->file($_FILES['profile_pic']['tmp_name']);

if (!in_array($real_type, $allowed_types)) {
    die("Invalid file type. Images only.");
}

// ─── 4. Extension check ─────────────────────────────────────────────────────
$original_name = basename($_FILES['profile_pic']['name']);
$extension     = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

if (!in_array($extension, $allowed_ext)) {
    die("Bad extension. jpg, png, or gif only.");
}

// ─── 5. Confirm it's a real upload ───────────────────────────────────────────
if (!is_uploaded_file($_FILES['profile_pic']['tmp_name'])) {
    die("Something fishy is going on.");
}

// ─── 6. Sanitize the filename ───────────────────────────────────────────────
$safe_name   = preg_replace("/[^a-zA-Z0-9._-]/", "", $original_name);
$unique_name = uniqid('pic_', true) . '_' . $safe_name;

// ─── 7. Create uploads folder if needed ─────────────────────────────────────
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// ─── 8. Move the file ───────────────────────────────────────────────────────
$destination = $upload_dir . $unique_name;

if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
    die("Failed to save file. Check permissions on uploads/");
}

// ─── 9. Store filename in session ───────────────────────────────────────────
$_SESSION['profile_pic'] = $unique_name;

// ─── 10. Redirect to result page ─────────────────────────────────────────────
header('Location: result.php');
exit;
