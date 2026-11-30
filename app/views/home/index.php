<!DOCTYPE html>
<html>
<head>
    <title>Internship &amp; Gig Wall</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Internship &amp; Gig Wall</h1>
        <div>
            <?php if (isset($_SESSION['role'])): ?>
                <a href="<?= BASE_URL ?>index.php?url=<?= htmlspecialchars($_SESSION['role']) ?>" class="btn btn-outline-primary">My Dashboard</a>
                <a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger">Logout</a>
                        <?php else: ?>
                <a href="<?= BASE_URL ?>index.php?url=auth/register" class="btn btn-outline-primary">Sign Up</a>
                <a href="<?= BASE_URL ?>index.php?url=auth/login" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>index.php" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Search by title or company name"
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control"
                   value="<?= htmlspecialchars($date) ?>">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= BASE_URL ?>index.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info">No posts found.</div>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <?= htmlspecialchars($post['company_name']) ?>
                    &middot; <?= htmlspecialchars($post['gig_type']) ?>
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

</body>
</html>