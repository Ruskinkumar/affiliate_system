<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$parent_id = $_POST['parent_id'] ?? null;
if (empty($name) || empty($email)) {
    die("Name and Email required");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid Email");
}
if ($parent_id === '' || $parent_id === null) {
    $parent_id = null;
}
$sql = "INSERT INTO users (name, email, parent_id)
        VALUES (:name, :email, :parent_id)";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':name', $name);
$stmt->bindParam(':email', $email);
if ($parent_id === null) {
    $stmt->bindValue(':parent_id', null, PDO::PARAM_NULL);
} else {
    $stmt->bindParam(':parent_id', $parent_id, PDO::PARAM_INT);
}
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Added</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="alert alert-success">
                            <h5 class="mb-2">User Added Successfully</h5>
                            <p class="mb-0">The user has been saved to the system.</p>
                        </div>
                        <a href="index.php" class="btn btn-primary mt-3">
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>