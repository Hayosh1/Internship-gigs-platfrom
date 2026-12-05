<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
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

<h2>Add New User</h2>

<?php foreach (($data['errors'] ?? []) as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<div class="form-box">
<form method="POST" enctype="multipart/form-data" action="<?= BASE_URL ?>index.php?url=admin/addUser">

    <label>First Name:</label><br>
    <input class="form-control" type="text" name="first_name" value="<?= htmlspecialchars($data['old']['first_name'] ?? '') ?>" required><br><br>

    <label>Last Name:</label><br>
    <input class="form-control" type="text" name="last_name" value="<?= htmlspecialchars($data['old']['last_name'] ?? '') ?>" required><br><br>

    <label>Email:</label><br>
    <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($data['old']['email'] ?? '') ?>" required><br><br>

    <label>Phone:</label><br>
    <input class="form-control" type="text" name="phone" value="<?= htmlspecialchars($data['old']['phone'] ?? '') ?>"><br><br>

    <label>Username:</label><br>
    <input class="form-control" type="text" name="username" value="<?= htmlspecialchars($data['old']['username'] ?? '') ?>" required><br><br>

    <label>Password:</label><br>
    <input class="form-control" type="password" name="password" required><br><br>

    <label>Profile Image:</label><br>
    <input class="form-control" type="file" name="profile_image" accept="image/*"><br>

    <label>Role:</label><br>
    <select class="form-select" name="role" required>
        <option value="candidate" <?= ($data['old']['role'] ?? '') === 'candidate' ? 'selected' : '' ?>>Candidate</option>
        <option value="company" <?= ($data['old']['role'] ?? '') === 'company' ? 'selected' : '' ?>>Company</option>
    </select><br><br>

    <label>Company Name (for Company only):</label><br>
    <input class="form-control" type="text" name="company_name" value="<?= htmlspecialchars($data['old']['company_name'] ?? '') ?>"><br><br>

    <button type="submit" class="btn btn-primary">Add User</button>

</form>
</div>

<br>

<a href="<?= BASE_URL ?>index.php?url=admin/users">Back to Users</a>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
