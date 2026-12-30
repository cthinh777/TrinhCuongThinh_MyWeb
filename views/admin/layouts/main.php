<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "MyShop Admin", ENT_QUOTES, "UTF-8") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/product-admin.css">
    <link rel="stylesheet" href="../assets/css/brand.css">
<link rel="stylesheet" href="../assets/css/user.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="admin-body">
    <div class="admin-wrapper">
        <?php require __DIR__ . "/header.php"; ?>
        <div class="admin-main">
            <?php require __DIR__ . "/sidebar.php"; ?>
            <main class="admin-content">
                <div class="content-caption">CONTENT</div>
                <section class="content-area">
                    <?= $content ?? "" ?>
                </section>
            </main>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </div>
</body>

</html>