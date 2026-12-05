
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>

<body class="container mt-5">

    <h1>Welcome Admin</h1>
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="card p-3">
                <h4>Manage Users</h4>
                <p>Add, edit, search and remove Candidates and Companies.</p>
                <a href="<?= BASE_URL ?>index.php?url=admin/users"
                   class="btn btn-primary">Manage Users</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h4>Manage Posts</h4>
                <p>Approve or reject company posts.</p>
                <a href="<?= BASE_URL ?>index.php?url=admin/posts"
                   class="btn btn-primary">Manage Posts</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h4>Public Wall</h4>
                <p>Edit or remove approved posts from the public wall.</p>
                <a href="<?= BASE_URL ?>index.php"
                   class="btn btn-primary">View Public Wall</a>
            </div>
        </div>

    </div>

    <br>

    <a href="<?= BASE_URL ?>index.php?url=auth/logout"
       class="btn btn-outline-danger">Logout</a>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
