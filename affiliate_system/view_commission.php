<?php
require 'db.php';
$sql = "
        SELECT
            c.id,
            c.from_user_id,
            c.sale_id,
            c.level,
            c.commission_amount,
            u.name AS user_name
        FROM commissions c
        INNER JOIN users u ON u.id = c.user_id
        ORDER BY c.id DESC
    ";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$commissionList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">Commission List</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>User</th>
                                        <th>From User</th>
                                        <th>Sale ID</th>
                                        <th>Level</th>
                                        <th>Commission Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($commissionList)) : ?>
                                        <?php foreach ($commissionList as $row) : ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                                <td><?= htmlspecialchars($row['from_user_id']) ?></td>
                                                <td><?= htmlspecialchars($row['sale_id']) ?></td>
                                                <td><?= htmlspecialchars($row['level']) ?></td>
                                                <td>₹ <?= number_format($row['commission_amount']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No Data Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>