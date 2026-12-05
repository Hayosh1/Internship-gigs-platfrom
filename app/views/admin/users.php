<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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

<h2>Manage Users</h2>

<a href="<?= BASE_URL ?>index.php?url=admin/addUser">
    <button type="button" class="btn btn-primary">Add New User</button>
</a>

<form method="GET" action="<?= BASE_URL ?>index.php" class="row g-2 my-3">
    <input type="hidden" name="url" value="admin/searchUsers">
    <div class="col-md-6">
        <input type="text" name="keyword" class="form-control"
               placeholder="Search by name, username, email, role or company"
               value="<?= htmlspecialchars($data['keyword'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="<?= BASE_URL ?>index.php?url=admin/users" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-box">
<table class="table table-hover align-middle">
    <tr>
        <th>ID</th>
        <th>Profile Image</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($data['users'])): ?>
        <?php foreach ($data['users'] as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>

                <td>
                    <?php if (!empty($user['profile_image'])): ?>
                        <img
                            src="<?= BASE_URL ?>assets/img/<?= htmlspecialchars($user['profile_image']) ?>"
                            alt="Profile"
                            width="60"
                            height="60"
                            style="object-fit:cover;border-radius:50%;">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($user['first_name']) ?></td>
                <td><?= htmlspecialchars($user['last_name']) ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>

                <td>
                    <?php if ($user['role'] !== 'admin'): ?>
                        <a href="<?= BASE_URL ?>index.php?url=admin/editUser/<?= (int)$user['id'] ?>"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                    <?php endif; ?>
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <form method="POST"
                              action="<?= BASE_URL ?>index.php?url=admin/deleteUser"
                              data-confirm="Are you sure you want to delete this user?">

                            <input type="hidden" name="user_id"
                                   value="<?= htmlspecialchars($user['id']) ?>">

                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    <?php else: ?>
                        Current Admin
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="9">No users found.</td>
        </tr>
    <?php endif; ?>
</table>
</div>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
