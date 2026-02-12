<?php
require 'db.php';
$message = '';
$messageType = 'danger';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $message = "Invalid Request Method";
} else {
    $user_id = trim($_POST['user_id'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    $errors = [];
    if ($user_id === '' || !filter_var($user_id, FILTER_VALIDATE_INT)) {
        $errors[] = "Valid User ID required";
    }
    if ($amount === '' || !is_numeric($amount) || (float)$amount <= 0) {
        $errors[] = "Valid Amount required";
    }
    if (!empty($errors)) {
        $message = implode("<br>", $errors);
    } else {
            $checkUser = $pdo->prepare("SELECT id FROM users WHERE id = :id");
            $checkUser->execute([':id' => $user_id]);

            if (!$checkUser->fetch()) {
                $message = "User Not Found";
            } else {
                $pdo->beginTransaction();
                $insertSale = $pdo->prepare("
                    INSERT INTO sales (user_id, amount)
                    VALUES (:user_id, :amount)
                ");

                $insertSale->execute([
                    ':user_id' => $user_id,
                    ':amount' => $amount
                ]);
                $sale_id = $pdo->lastInsertId();
                $levels = [10, 5, 3, 2, 1];
                $currentUser = $user_id;
                $getParentStmt = $pdo->prepare("
                    SELECT parent_id FROM users WHERE id = :id
                ");
                $insertCommissionStmt = $pdo->prepare("
                    INSERT INTO commissions
                    (user_id, from_user_id, sale_id, level, commission_amount)
                    VALUES
                    (:user_id, :from_user, :sale_id, :level, :commission)
                ");
                foreach ($levels as $index => $percentage) {
                    $getParentStmt->execute([':id' => $currentUser]);
                    $parent = $getParentStmt->fetchColumn();
                    if (!$parent) {
                        break;
                    }
                    $commission = ((float)$amount * $percentage) / 100;
                    $insertCommissionStmt->execute([
                        ':user_id' => $parent,
                        ':from_user' => $user_id,
                        ':sale_id' => $sale_id,
                        ':level' => $index + 1,
                        ':commission' => $commission
                    ]);
                    $currentUser = $parent;
                }
                $pdo->commit();
                $message = "Sale Added & Commission Distributed Successfully";
                $messageType = "success";
            }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sale Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4 class="mb-4">Sale Status</h4>
                    <?php if (!empty($message)) : ?>
                        <div class="alert alert-<?= htmlspecialchars($messageType) ?>">
                            <?= $message ?>
                        </div>
                    <?php endif; ?>
                    <a href="index.php" class="btn btn-primary">
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
