<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
<<<<<<< HEAD
	<div class="mb-3">
    <label class="form-label">User Role</label>
    <input type="text" class="form-control"
           value="<?= htmlspecialchars($user['role']) ?>" readonly>
</div>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4" style="max-width: 700px;">
    <div class="text-end mb-2"><a href="<?= BASE_URL ?>index.php?url=auth/logout" class="btn btn-outline-danger btn-sm">Logout</a></div>

=======
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
</head>
<body class="container mt-4" style="max-width: 700px;">
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
    <a href="<?= BASE_URL ?>index.php?url=candidate">&larr; Back to posts</a>
    <h1 class="mt-3">My Profile</h1>

    <?php if ($success): ?>
        <div class="alert alert-success">Profile updated.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($user['profile_image'])): ?>
        <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($user['profile_image']) ?>"
             alt="Profile image" class="rounded mb-3" style="width:120px;height:120px;object-fit:cover;">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" action="<?= BASE_URL ?>index.php?url=candidate/editProfile">
        <div class="mb-3">
            <label class="form-label">Profile image (jpg, png, gif or webp, max 2 MB)</label>
            <input type="file" name="profile_image" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">First name</label>
            <input type="text" name="first_name" class="form-control"
                   value="<?= htmlspecialchars($user['first_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Last name</label>
            <input type="text" name="last_name" class="form-control"
                   value="<?= htmlspecialchars($user['last_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email" class="form-control"
                   value="<?= htmlspecialchars($user['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Save profile</button>
    </form>
<<<<<<< HEAD
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
</body>
</html>