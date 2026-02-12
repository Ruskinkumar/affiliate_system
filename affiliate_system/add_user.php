<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4 text-center">Add User</h4>
                    <form method="POST" action="insert_user.php">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Parent ID</label>
                            <input type="number" name="parent_id" class="form-control">
                            <div class="form-text">Leave empty for root user</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Add User
                            </button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <a href="index.php" class="btn btn-link">← Back to Dashboard</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
