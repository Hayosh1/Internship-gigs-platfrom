<!DOCTYPE html>
<html>
<head>
    <title>Internship &amp; Gig Posts</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<<<<<<< HEAD
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
</head>
<body class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Available Posts</h1>
        <div>
            <a href="<?= BASE_URL ?>index.php?url=candidate/viewProfile" class="btn btn-outline-secondary">My Profile</a>
            <a href="<?= BASE_URL ?>index.php?url=candidate/viewSavedPosts" class="btn btn-outline-primary">Saved Posts</a>
            <a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>
       <?php if (isset($_GET['sent'])): ?>
        <div class="alert alert-success">Your proposal was sent.</div>
    <?php endif; ?>

        <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">Post saved.</div>
    <?php endif; ?>
    <form method="GET" action="<?= BASE_URL ?>index.php" class="row g-2 mb-4">
        <input type="hidden" name="url" value="candidate/searchListing">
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
            <a href="<?= BASE_URL ?>index.php?url=candidate" class="btn btn-outline-secondary">Reset</a>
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
<<<<<<< HEAD
                    <a href="<?= BASE_URL ?>index.php?url=home/viewCompany/<?= (int)$post['company_id'] ?>"><?= htmlspecialchars($post['company_name']) ?></a>
=======
                    <?= htmlspecialchars($post['company_name']) ?>
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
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
<<<<<<< HEAD
                    <form class="save-form" method="POST" action="<?= BASE_URL ?>index.php?url=candidate/savePost/<?= (int)$post['id'] ?>">
=======
                    <form method="POST" action="<?= BASE_URL ?>index.php?url=candidate/savePost/<?= (int)$post['id'] ?>">
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

<<<<<<< HEAD
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
</body>
</html>