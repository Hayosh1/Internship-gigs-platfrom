<!DOCTYPE html>
<html>
<head>
    <title>Company Profile</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <a href="<?= BASE_URL ?>index.php?url=company">&larr; Back to dashboard</a>
    <h1 class="mt-3">Company Profile</h1>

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

    <form method="POST" action="<?= BASE_URL ?>index.php?url=company/updateProfile">
        <div class="mb-3">
            <label class="form-label">Company name</label>
            <input type="text" name="company_name" class="form-control"
                   value="<?= htmlspecialchars($company['company_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">First name</label>
            <input type="text" name="first_name" class="form-control"
                   value="<?= htmlspecialchars($company['first_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Last name</label>
            <input type="text" name="last_name" class="form-control"
                   value="<?= htmlspecialchars($company['last_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email" class="form-control"
                   value="<?= htmlspecialchars($company['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($company['phone'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Save profile</button>
        <a href="<?= BASE_URL ?>index.php?url=company/password" class="btn btn-outline-secondary">Change password</a>
    </form>
</body>
</html>