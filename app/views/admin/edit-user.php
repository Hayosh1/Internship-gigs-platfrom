<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="container mt-4">
<?php require "../app/views/partials/navbar.php"; ?>


<h2>Edit User</h2>

<?php foreach (($data['errors'] ?? []) as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<div class="form-box">
<form method="POST" enctype="multipart/form-data" action="<?= BASE_URL ?>index.php?url=admin/editUser/<?= (int)$data['user']['id'] ?>">

    <label>First Name:</label><br>
    <input class="form-control" type="text" name="first_name" value="<?= htmlspecialchars($data['user']['first_name'] ?? '') ?>" required><br><br>

    <label>Last Name:</label><br>
    <input class="form-control" type="text" name="last_name" value="<?= htmlspecialchars($data['user']['last_name'] ?? '') ?>" required><br><br>

    <label>Email:</label><br>
    <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($data['user']['email'] ?? '') ?>" required><br><br>

    <label>Phone:</label><br>
    <input class="form-control" type="text" name="phone" value="<?= htmlspecialchars($data['user']['phone'] ?? '') ?>"><br><br>

    <label>New Password (leave empty to keep the old one):</label><br>
    <input class="form-control" type="password" name="password"><br><br>

    <?php if (!empty($data['user']['profile_image'])): ?>
        <img src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($data['user']['profile_image']) ?>" alt="Profile" width="70" height="70" style="object-fit:cover;border-radius:50%%;"><br><br>
    <?php endif; ?>
    <label>Profile Image:</label><br>
    <input class="form-control" type="file" name="profile_image" accept="image/*"><br>

    <label>Role:</label><br>
    <select class="form-select" name="role" required>
        <option value="candidate" <?= ($data['user']['role'] ?? '') === 'candidate' ? 'selected' : '' ?>>Candidate</option>
        <option value="company" <?= ($data['user']['role'] ?? '') === 'company' ? 'selected' : '' ?>>Company</option>
    </select><br><br>

    <label>Company Name (for Company only):</label><br>
    <input class="form-control" type="text" name="company_name" value="<?= htmlspecialchars($data['user']['company_name'] ?? '') ?>"><br><br>

    <button type="submit" class="btn btn-primary">Save Changes</button>

</form>
</div>

<br>

<a href="<?= BASE_URL ?>index.php?url=admin/users">Back to Users</a>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
