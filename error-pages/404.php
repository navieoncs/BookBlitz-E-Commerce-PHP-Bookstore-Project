<?php
$pageTitle = "Page Not Found";
require_once "../includes/header.php";
?>
<section class="error-page">
    <div class="container">
        <h1>404 - Page Not Found</h1>
        <p>The page you are looking for could not be found.</p>
        <a href="../index.php" class="btn">Return Home</a>
    </div>
</section>
<style>
.error-page { padding: 100px 0; text-align: center; }
.error-page h1 { color: var(--primary-color); font-size: 3rem; margin-bottom: 20px; }
</style>
<?php require_once "../includes/footer.php"; ?>