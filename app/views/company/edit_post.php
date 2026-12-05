<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>

    <h1>Edit Post</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>index.php?url=company/editPost/<?= $post['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control"
                   value="<?= htmlspecialchars($post['title']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gig type</label>
            <select name="gig_type" class="form-select">
                <option value="fixed"  <?= $post['gig_type'] === 'fixed'  ? 'selected' : '' ?>>Fixed</option>
                <option value="hourly" <?= $post['gig_type'] === 'hourly' ? 'selected' : '' ?>>Hourly</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Budget</label>
            <input type="text" name="budget" class="form-control"
                   value="<?= htmlspecialchars($post['budget']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($post['description']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="<?= BASE_URL ?>index.php?url=company/viewPosts" class="btn btn-secondary">Cancel</a>
    </form>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
