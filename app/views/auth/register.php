<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<<<<<<< HEAD
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
</head>
<body class="bg-light">
    <div class="container mt-4 mb-4" style="max-width: 500px;">
        <div class="card shadow p-4">
            <h3 class="mb-3 text-center">Create an account</h3>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>index.php?url=auth/register">
                <div class="mb-3">
                    <label class="form-label">I am a</label>
                    <select name="role" id="role" class="form-select" onchange="toggleCompany()">
                        <option value="candidate" <?= $old['role'] === 'candidate' ? 'selected' : '' ?>>Candidate (Intern)</option>
                        <option value="company" <?= $old['role'] === 'company' ? 'selected' : '' ?>>Company</option>
                    </select>
                </div>
                <div class="mb-3" id="companyBox" style="display:none;">
                    <label class="form-label">Company name</label>
                    <input type="text" name="company_name" class="form-control"
                           value="<?= htmlspecialchars($old['company_name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">First name</label>
                    <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($old['first_name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Last name</label>
                    <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($old['last_name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" value="<?= htmlspecialchars($old['email']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone (optional)</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($old['phone']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($old['username']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm password</label>
                    <input type="password" name="confirm_password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
            </form>

            <p class="text-center mt-3 mb-0">
                Already have an account?
                <a href="<?= BASE_URL ?>index.php?url=auth/login">Login</a>
            </p>
        </div>
    </div>

    <script>
        
        function toggleCompany() {
            var role = document.getElementById('role').value;
            document.getElementById('companyBox').style.display = (role === 'company') ? 'block' : 'none';
        }
        toggleCompany();
    </script>
<<<<<<< HEAD
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
</body>
</html>