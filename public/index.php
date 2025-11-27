<?php
// Start session if needed
session_start();

// Set default page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$views_path = "../views";

$page_path = "$views_path/$page.php"; // جرب ملف باسم page.php مباشرة
if (!file_exists($page_path)) {
    $page_path = "$views_path/$page/index.php"; // جرب index.php جوه فولدر page
}

// لو مش موجود لسه
if (!file_exists($page_path)) {
    die("Error: Page not found: $page_path");
}

// Capture page content
ob_start();
include $page_path;
$content = ob_get_clean();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="icon" type="image/x-icon" href="assets/img/amazon_logo1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<?php include "$views_path/header.php"; ?>

<main>
    <?php echo $content; ?>
</main>

<?php include "$views_path/footer.php"; ?>

</body>
</html>
