<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $con->query("DELETE FROM providers WHERE id = $id");
    header("Location: providers.php");
    exit();
}

// Handle ban
if (isset($_GET['ban'])) {
    $id = intval($_GET['ban']);
    $con->query("UPDATE providers SET is_banned = 1 WHERE id = $id");
    header("Location: providers.php");
    exit();
}

// Handle unban
if (isset($_GET['unban'])) {
    $id = intval($_GET['unban']);
    $con->query("UPDATE providers SET is_banned = 0 WHERE id = $id");
    header("Location: providers.php");
    exit();
}

// Handle search
$search_term = '';
$where_clause = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $where_clause = "WHERE 
        name LIKE '%$search_term%' OR
        email LIKE '%$search_term%' OR
        phone LIKE '%$search_term%' OR
        identity_card LIKE '%$search_term%'";
}

// Fetch providers with optional search
$providers = $con->query("SELECT * FROM providers $where_clause ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Providers</title>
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
            <h3>All Providers</h3>

            <!-- Search Form -->
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control custom-search-box"
                           placeholder="Search providers..."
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>ID Card</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $providers->fetch_assoc()): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td><?= htmlspecialchars($p['phone']) ?></td>
                            <td><?= htmlspecialchars($p['identity_card']) ?></td>
                            <td>
                                <?php if ($p['is_banned']): ?>
                                    <span class="badge bg-danger">Banned</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="providers.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">Delete</a>
                                <?php if ($p['is_banned']): ?>
                                    <a href="providers.php?unban=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Unban</a>
                                <?php else: ?>
                                    <a href="providers.php?ban=<?= $p['id'] ?>" class="btn btn-sm btn-secondary">Ban</a>
                                <?php endif; ?>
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
