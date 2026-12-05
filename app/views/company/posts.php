<!DOCTYPE html>
<html>
<head>
    <title>My Posts</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>

    <a href="<?= BASE_URL ?>index.php?url=company">&larr; Back to dashboard</a>
    <h2 class="mt-3">My Posts</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="<?= BASE_URL ?>index.php?url=company/addPostForm" class="btn btn-primary">+ Add Post</a>

        <form method="GET" action="<?= BASE_URL ?>index.php" class="d-flex">
            <input type="hidden" name="url" value="company/searchPosts">
            <input type="text" name="keyword" class="form-control me-2" placeholder="Search my posts"
                   value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-outline-primary">Search</button>
        </form>
    </div>

    <?php if (empty($posts)): ?>
        <p><?= $keyword !== '' ? 'No posts match your search.' : 'You have no posts yet.' ?></p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Budget</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Proposals</th>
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
                        <td><?= htmlspecialchars(substr($post['created_at'], 0, 10)) ?></td>
                        <td><?= (int)$post['proposal_count'] ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>index.php?url=company/viewCandidateProposals/<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">View proposals</a>
                            <a href="<?= BASE_URL ?>index.php?url=company/editPostForm/<?= $post['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="<?= BASE_URL ?>index.php?url=company/deletePost/<?= $post['id'] ?>" class="d-inline"
                                  onsubmit="return confirm('Delete this post?');">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
