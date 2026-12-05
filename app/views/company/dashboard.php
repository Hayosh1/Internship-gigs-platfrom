<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>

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

    <div class="mb-4">
        <a href="<?= BASE_URL ?>index.php?url=company/viewPosts" class="btn btn-primary">My Posts</a>
        <a href="<?= BASE_URL ?>index.php?url=company/addPostForm" class="btn btn-outline-primary">+ Add Post</a>
        <a href="<?= BASE_URL ?>index.php?url=company/viewProfile" class="btn btn-outline-secondary">My Profile</a>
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
