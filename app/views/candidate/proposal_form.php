<!DOCTYPE html>
<html>
<head>
    <title>Apply</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4" style="max-width: 700px;">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>


    <h2>Apply to: <?= htmlspecialchars($post['title']) ?></h2>
    <p class="text-muted">Write a short message to the company about why you fit this gig.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>index.php?url=candidate/submitProposal/<?= (int)$post['id'] ?>">
        <div class="mb-3">
            <textarea name="message" rows="6" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Proposal</button>
        <a href="<?= BASE_URL ?>index.php?url=candidate" class="btn btn-outline-secondary">Cancel</a>
    </form>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>