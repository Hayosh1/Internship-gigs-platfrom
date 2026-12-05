<!DOCTYPE html>
<html>
<head>
    <title>Proposals</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>

    <a href="<?= BASE_URL ?>index.php?url=company/viewPosts">&larr; Back to my posts</a>

    <h2 class="mt-3">Proposals for: <?= htmlspecialchars($post['title']) ?></h2>
    <p>Post status: <strong><?= htmlspecialchars($post['status']) ?></strong></p>

    <?php if (empty($proposals)): ?>
        <p>No proposals yet.</p>
    <?php else: ?>
        <?php foreach ($proposals as $p): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></h5>
                    <p class="text-muted">
                        <?= htmlspecialchars($p['email']) ?> &middot;
                        Submitted <?= htmlspecialchars(substr($p['submitted_at'], 0, 10)) ?>
                    </p>
                    <p><?= htmlspecialchars($p['message']) ?></p>
                    <p>Status: <strong><?= htmlspecialchars($p['status']) ?></strong></p>

                    <?php if ($p['status'] === 'pending' && $post['status'] === 'approved'): ?>
                        <form method="POST" action="<?= BASE_URL ?>index.php?url=company/acceptProposal/<?= $p['id'] ?>" class="d-inline">
                            <button type="submit" class="btn btn-success">Accept</button>
                        </form>
                        <form method="POST" action="<?= BASE_URL ?>index.php?url=company/rejectProposal/<?= $p['id'] ?>" class="d-inline">
                            <button type="submit" class="btn btn-danger">Reject</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
