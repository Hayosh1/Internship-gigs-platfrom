<!DOCTYPE html>
<html>
<head>
    <title>Saved Posts</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
<?php require "../app/views/partials/navbar.php"; ?>


    <h1 class="page-title">Saved Posts</h1>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info">You have no saved posts yet.</div>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <a href="<?= BASE_URL ?>index.php?url=home/viewCompany/<?= (int)$post['company_id'] ?>"><?= htmlspecialchars($post['company_name']) ?></a>
                    &middot; <?= htmlspecialchars($post['gig_type']) ?>
                    &middot; Budget: <?= htmlspecialchars($post['budget']) ?>
                </h6>
                <p class="card-text"><?= nl2br(htmlspecialchars($post['description'])) ?></p>
                <small class="text-muted">
                    Posted: <?= htmlspecialchars(substr($post['created_at'], 0, 10)) ?>
                    &middot; Proposals: <?= (int)$post['proposal_count'] ?>
                </small>
                <div class="mt-3 d-flex gap-2">
                    <a href="<?= BASE_URL ?>index.php?url=candidate/proposalForm/<?= (int)$post['id'] ?>"
                       class="btn btn-sm btn-success">Apply</a>
                    <form method="POST" action="<?= BASE_URL ?>index.php?url=candidate/removeSaved/<?= (int)$post['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>