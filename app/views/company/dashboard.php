<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
<?php require "../app/views/partials/navbar.php"; ?>


    <div class="d-flex align-items-center mb-3">
        <?php if (!empty($company['profile_image'])): ?>
            <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($company['profile_image']) ?>"
                 alt="Profile" class="rounded-circle me-3" style="width:64px;height:64px;object-fit:cover;">
        <?php endif; ?>
        <div>
            <h1 class="mb-0">Welcome <?= htmlspecialchars($company['company_name']) ?></h1>
            <div class="text-muted"><?= htmlspecialchars($company['email']) ?></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="fs-2"><?= $stats['total'] ?></div>Total posts
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="fs-2"><?= $stats['pending'] ?></div>Waiting for approval
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="fs-2"><?= $stats['approved'] ?></div>On the wall
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="fs-2"><?= $stats['proposals'] ?></div>Proposals received
            </div></div>
        </div>
    </div>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
