<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($company['company_name']) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
<?php require "../app/views/partials/navbar.php"; ?>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-3">
            <?php if (!empty($company['profile_image'])): ?>
                <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($company['profile_image']) ?>"
                     alt="Logo" width="70" height="70" style="object-fit:cover;border-radius:50%;">
            <?php endif; ?>
            <h1 class="mb-0"><?= htmlspecialchars($company['company_name']) ?></h1>
        </div>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-outline-primary">Back to Wall</a>
    </div>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info">This company has no published posts.</div>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <?= htmlspecialchars($post['gig_type']) ?>
                    &middot; Budget: <?= htmlspecialchars($post['budget']) ?>
                </h6>
                <p class="card-text"><?= nl2br(htmlspecialchars($post['description'])) ?></p>
                <small class="text-muted">
                    Posted: <?= htmlspecialchars(substr($post['created_at'], 0, 10)) ?>
                    &middot; Proposals: <?= (int)$post['proposal_count'] ?>
                </small>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
