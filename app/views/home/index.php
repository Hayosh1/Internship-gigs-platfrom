<<<<<<< HEAD

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
<!DOCTYPE html>
<html>
<head>
    <title>Internship &amp; Gig Wall</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<<<<<<< HEAD
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4" data-wall-signature="<?= htmlspecialchars($signature ?? '') ?>" data-feed-url="<?= BASE_URL ?>index.php?url=home/feed">
=======
</head>
<body class="container mt-4">
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Internship &amp; Gig Wall</h1>
        <div>
            <?php if (isset($_SESSION['role'])): ?>
<<<<<<< HEAD
                <a href="<?= BASE_URL ?>index.php?url=<?= htmlspecialchars($_SESSION['role']) ?>"
                   class="btn btn-outline-primary">My Dashboard</a>

                <a href="<?= BASE_URL ?>index.php?url=auth/logout"
                   class="btn btn-outline-danger">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>index.php?url=auth/register"
                   class="btn btn-outline-primary">Sign Up</a>

                <a href="<?= BASE_URL ?>index.php?url=auth/login"
                   class="btn btn-primary">Login</a>
=======
                <a href="<?= BASE_URL ?>index.php?url=<?= htmlspecialchars($_SESSION['role']) ?>" class="btn btn-outline-primary">My Dashboard</a>
                <a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger">Logout</a>
                        <?php else: ?>
                <a href="<?= BASE_URL ?>index.php?url=auth/register" class="btn btn-outline-primary">Sign Up</a>
                <a href="<?= BASE_URL ?>index.php?url=auth/login" class="btn btn-primary">Login</a>
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
            <?php endif; ?>
        </div>
    </div>

    <form method="GET" action="<?= BASE_URL ?>index.php" class="row g-2 mb-4">
<<<<<<< HEAD
        <input type="hidden" name="url" value="home/searchListing">
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
        <div class="col-md-5">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Search by title or company name"
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
<<<<<<< HEAD

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
        <div class="col-md-3">
            <input type="date" name="date" class="form-control"
                   value="<?= htmlspecialchars($date) ?>">
        </div>
<<<<<<< HEAD

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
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
<<<<<<< HEAD

                <h5 class="card-title">
                    <?= htmlspecialchars($post['title']) ?>
                </h5>

                <h6 class="card-subtitle mb-2 text-muted">
                    <a href="<?= BASE_URL ?>index.php?url=home/viewCompany/<?= (int)$post['company_id'] ?>"><?= htmlspecialchars($post['company_name']) ?></a>
                    &middot; <?= htmlspecialchars($post['gig_type']) ?>
                    &middot; Budget: <?= htmlspecialchars($post['budget']) ?>
                </h6>

                <p class="card-text">
                    <?= nl2br(htmlspecialchars($post['description'])) ?>
                </p>

=======
                <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <?= htmlspecialchars($post['company_name']) ?>
                    &middot; <?= htmlspecialchars($post['gig_type']) ?>
                    &middot; Budget: <?= htmlspecialchars($post['budget']) ?>
                </h6>
                <p class="card-text"><?= nl2br(htmlspecialchars($post['description'])) ?></p>
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
                <small class="text-muted">
                    Posted: <?= htmlspecialchars(substr($post['created_at'], 0, 10)) ?>
                    &middot; Proposals: <?= (int)$post['proposal_count'] ?>
                </small>
<<<<<<< HEAD

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>

                    <hr>

                    <h6>Admin Actions</h6>

                    <details class="mb-3">
                        <summary class="btn btn-sm btn-outline-primary">
                            Edit Post
                        </summary>

                        <form method="POST"
                              action="<?= BASE_URL ?>index.php?url=admin/editApprovedPost"
                              class="mt-3">

                            <input type="hidden" name="post_id"
                                   value="<?= (int)$post['id'] ?>">

                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control mb-2"
                                   value="<?= htmlspecialchars($post['title']) ?>" required>

                            <label class="form-label">Gig Type</label>
                            <select name="gig_type" class="form-select mb-2" required>
                                <option value="fixed"
                                    <?= $post['gig_type'] === 'fixed' ? 'selected' : '' ?>>
                                    Fixed
                                </option>

                                <option value="hourly"
                                    <?= $post['gig_type'] === 'hourly' ? 'selected' : '' ?>>
                                    Hourly
                                </option>
                            </select>

                            <label class="form-label">Budget</label>
                            <input type="number" name="budget" class="form-control mb-2"
                                   step="0.01" min="0"
                                   value="<?= htmlspecialchars($post['budget']) ?>" required>

                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control mb-2"
                                      rows="4" required><?= htmlspecialchars($post['description']) ?></textarea>

                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </form>
                    </details>

                    <form method="POST"
                          action="<?= BASE_URL ?>index.php?url=admin/removeApprovedPost"
                          onsubmit="return confirm('Remove this post from the public wall?');">

                        <input type="hidden" name="post_id"
                               value="<?= (int)$post['id'] ?>">

                        <button type="submit" class="btn btn-danger btn-sm">
                            Remove from Wall
                        </button>
                    </form>

                <?php endif; ?>

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
            </div>
        </div>
    <?php endforeach; ?>

<<<<<<< HEAD
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
=======
</body>
</html>
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
