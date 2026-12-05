<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">

    <div class="mb-3">
        <a href="<?= BASE_URL ?>index.php?url=admin" class="btn btn-outline-primary btn-sm">Dashboard</a>
        <a href="<?= BASE_URL ?>index.php?url=admin/users" class="btn btn-outline-primary btn-sm">Users</a>
        <a href="<?= BASE_URL ?>index.php?url=admin/posts" class="btn btn-outline-primary btn-sm">Posts</a>
        <a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>

<h2>Manage Posts</h2>

<div class="table-box">
<table class="table table-hover align-middle">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Company ID</th>
        <th>Gig Type</th>
        <th>Budget</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($data['posts'])): ?>
        <?php foreach ($data['posts'] as $post): ?>
            <tr>
                <td><?= htmlspecialchars($post['id']) ?></td>
                <td><?= htmlspecialchars($post['title']) ?></td>
                <td><?= htmlspecialchars($post['company_id']) ?></td>
                <td><?= htmlspecialchars($post['gig_type']) ?></td>
                <td><?= htmlspecialchars($post['budget']) ?></td>
                <td><?= htmlspecialchars($post['status']) ?></td>

                <td>
                    <?php if ($post['status'] === 'pending'): ?>

                        <form method="POST" action="<?= BASE_URL ?>index.php?url=admin/approvePost">
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>

                        <form method="POST" action="<?= BASE_URL ?>index.php?url=admin/rejectPost">
                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-warning">Reject</button>
                        </form>

                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">No posts found.</td>
        </tr>
    <?php endif; ?>
</table>
</div>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
