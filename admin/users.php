<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || ($_SESSION["user_type"] ?? '') !== 'admin') {
    header("location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$message = '';

// Delete customer
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && is_numeric($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // Prevent deleting last admins? (simple safeguard)
    // Also prevent deleting the currently logged-in admin.
    if ($user_id === (int)($_SESSION['user_id'] ?? 0)) {
        $message = 'You cannot delete your own admin account.';
    } else {
        $stmtCheck = $conn->prepare('SELECT user_type FROM users WHERE user_id = ?');
        if ($stmtCheck) {
            $stmtCheck->bind_param('i', $user_id);
            $stmtCheck->execute();
            $stmtCheck->bind_result($user_type);
            $stmtCheck->fetch();
            $stmtCheck->close();

            if ($user_type === 'customer') {
                $stmtDel = $conn->prepare('DELETE FROM users WHERE user_id = ?');
                if ($stmtDel) {
                    $stmtDel->bind_param('i', $user_id);
                    if ($stmtDel->execute()) {
                        $message = 'User deleted successfully.';
                    } else {
                        $message = 'Failed to delete user.';
                    }
                    $stmtDel->close();
                } else {
                    $message = 'Database error preparing delete.';
                }
            } else {
                $message = 'Only customer accounts can be deleted from this page.';
            }
        } else {
            $message = 'Database error preparing user lookup.';
        }
    }

    header('Location: users.php');
    exit;
}

// List users
$users = [];
$sql = 'SELECT user_id, full_name, email, phone_number, user_type, id_no, created_at FROM users ORDER BY user_type ASC, user_id DESC';
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $users[] = $row;
    }
    $res->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Users</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background-color: #343a40; color: white; padding: 15px; text-align: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .container { max-width: 1400px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #333; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .badge { display:inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; }
        .badge-admin { background: #cce5ff; color: #004085; border: 1px solid #cce5ff; }
        .badge-customer { background: #d4edda; color: #155724; border: 1px solid #d4edda; }
        .actions a { text-decoration:none; padding: 6px 10px; border-radius: 6px; border: 1px solid #ddd; background:#fff; color:#333; display:inline-block; }
        .actions a.delete { border-color:#dc3545; background:#dc3545; color:#fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>👤 Manage Users</h1>
        <a href="dashboard.php">← Back to Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <h2>All Accounts</h2>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>User Type</th>
                    <th>Admin ID No</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) === 0): ?>
                    <tr><td colspan="8" style="text-align:center; padding:20px;">No users found.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?php echo (int)$u['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($u['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($u['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($u['phone_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php
                                    $type = $u['user_type'] ?? '';
                                    $badgeClass = ($type === 'admin') ? 'badge-admin' : 'badge-customer';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($u['id_no'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($u['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="actions">
                                <?php if (($u['user_type'] ?? '') === 'customer'): ?>
                                    <a class="delete" href="users.php?action=delete&id=<?php echo (int)$u['user_id']; ?>" onclick="return confirm('Delete this customer account?');">Delete</a>
                                <?php else: ?>
                                    <span style="color:#888;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

