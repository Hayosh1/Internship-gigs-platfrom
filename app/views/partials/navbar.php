<?php
$role = $_SESSION['role'] ?? null;
$current = $_GET['url'] ?? '';

if ($role === 'admin') {
    $links = [
        ['admin', 'Dashboard'],
        ['admin/users', 'Users'],
        ['admin/posts', 'Posts'],
        ['admin/addUser', 'Add User'],
        ['', 'Public Wall']
    ];
} elseif ($role === 'company') {
    $links = [
        ['company', 'Dashboard'],
        ['company/viewPosts', 'My Posts'],
        ['company/addPostForm', 'Add Post'],
        ['company/viewProfile', 'Profile'],
        ['', 'Public Wall']
    ];
} elseif ($role === 'candidate') {
    $links = [
        ['candidate', 'Browse Posts'],
        ['candidate/viewSavedPosts', 'Saved Posts'],
        ['candidate/viewProfile', 'Profile'],
        ['', 'Public Wall']
    ];
} else {
    $links = [
        ['', 'Public Wall'],
        ['auth/login', 'Login'],
        ['auth/register', 'Sign Up']
    ];
}
?>
<nav class="site-nav">
    <a class="brand" href="<?= BASE_URL ?>index.php">Intern<span>Gig</span></a>

    <button type="button" class="nav-toggle" aria-label="Menu">&#9776;</button>

    <div class="nav-links">
        <?php foreach ($links as $link): ?>
            <?php
            $active = ($link[0] === '' && $current === '')
                   || ($link[0] !== '' && $current === $link[0]);
            ?>
            <a href="<?= BASE_URL ?>index.php<?= $link[0] === '' ? '' : '?url=' . $link[0] ?>"
               class="<?= $active ? 'active' : '' ?>"><?= $link[1] ?></a>
        <?php endforeach; ?>

        <?php if ($role): ?>
            <span class="role-chip"><?= htmlspecialchars(ucfirst($role)) ?></span>
            <a href="<?= BASE_URL ?>index.php?url=auth/logout" class="logout-link">Logout</a>
        <?php endif; ?>
    </div>
</nav>
