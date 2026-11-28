<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Welcome <?= htmlspecialchars($company['company_name']) ?></h1>
    <p>Email: <?= htmlspecialchars($company['email']) ?></p>
</body>
</html>