<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Welcome <?= htmlspecialchars($company['company_name']) ?></h1>
    <p>Email: <?= htmlspecialchars($company['email']) ?></p>
   <a href="<?= BASE_URL ?>index.php?url=company/profile" class="btn btn-outline-secondary">My Profile</a>

    <h3 class="mt-4">My Posts</h3>
        <a href="<?= BASE_URL ?>index.php?url=company/create" class="btn btn-primary mb-3">+ Add Post</a>

    <?php if (empty($posts)): ?>
        <p>You have no posts yet.</p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Budget</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= htmlspecialchars($post['title']) ?></td>
                        <td><?= htmlspecialchars($post['gig_type']) ?></td>
                        <td><?= htmlspecialchars($post['budget']) ?></td>
                        <td><?= htmlspecialchars($post['status']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>index.php?url=company/proposals/<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">View proposals</a>
                            <a href="<?= BASE_URL ?>index.php?url=company/edit/<?= $post['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="<?= BASE_URL ?>index.php?url=company/delete/<?= $post['id'] ?>" class="d-inline"
                                  onsubmit="return confirm('Delete this post?');">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>