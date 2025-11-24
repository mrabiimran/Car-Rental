<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

// Approve user
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $con->query("UPDATE users SET is_approved = 1 WHERE id = $id");
    header("Location: users.php");
    exit();
}

// Reject user
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $con->query("UPDATE users SET is_approved = 0 WHERE id = $id");
    header("Location: users.php");
    exit();
}

// Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $con->query("DELETE FROM users WHERE id = $id");
    header("Location: users.php");
    exit();
}

// Handle search
$search_term = '';
$where_clause = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $where_clause = "WHERE 
        username LIKE '%$search_term%' OR
        email LIKE '%$search_term%' OR
        phone LIKE '%$search_term%' OR
        license_number LIKE '%$search_term%' OR
        identity_card LIKE '%$search_term%' OR
        created_at LIKE '%$search_term%'";
}

// Fetch users with optional search
$users = $con->query("SELECT * FROM users $where_clause ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <?php include 'headlink.php'; ?>
    <style>
        .custom-search-box {
            width: 300px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="sb-nav-fixed">
<?php include 'nav.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h3>Registered Users</h3>

            <!-- Search Form -->
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control custom-search-box"
                        placeholder="Search users..."
                        value="<?php echo htmlspecialchars($search_term); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>License #</th>
                        <th>NIC</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone']) ?></td>
                            <td><?= htmlspecialchars($user['license_number']) ?></td>
                            <td><?= htmlspecialchars($user['identity_card']) ?></td>
                            <td>
                                <?php if ($user['is_approved']): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($user['created_at']) ?></td>
                            <td>
                                <?php if (!$user['is_approved']): ?>
                                    <a href="users.php?approve=<?= $user['id'] ?>" class="btn btn-sm btn-success mb-1">Approve</a>
                                <?php else: ?>
                                    <a href="users.php?reject=<?= $user['id'] ?>" class="btn btn-sm btn-warning mb-1">Reject</a>
                                <?php endif; ?>
                                <a href="users.php?delete=<?= $user['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
