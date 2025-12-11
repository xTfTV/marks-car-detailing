<?php

require_once 'authorization.php';
require_once 'database.php';

admin_require();

// Handling simple delete cases
// Use $_GET here since we are the admin and have the authority to see the data and easily manipulate it
if (isset($_GET['del_inquiry'])) {
    $id = (int)$_GET['del_inquiry'];
    $pdo->prepare('DELETE FROM inquiries WHERE inquiry_id=?')->execute([$id]);
    header('Location: administrator.php');
    exit;
}

if (isset($_GET['del_user'])) {
    $id = (int)$_GET['del_user'];
    // Creating self-deletion avoidance
    if ($id !== (int)current_user()['user_id']) {
        $pdo->prepare('DELETE FROM users WHERE user_id=?')->execute([$id]);
    }
    header('Location: administrator.php');
    exit;
}

// Grabbing the data from the DB in order to display it in the HTML table
$inquiry = $pdo->query('SELECT inquiry_id, name, email, phone, message, created_at FROM inquiries ORDER BY created_at DESC')->fetchAll();
$user = $pdo->query('SELECT user_id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: system-ui;
            background: #000000;
            color: #ffffff;
            margin: 0;
        }
        header, main {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }
        a {
            color: #EF4444;
            text-decoration: none;
        }
        a:hover {
            color: #DC2626;
            text-decoration: underline;
        }
        .button {
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #2E3A4B;
            background: #1F2937;
            color: #ffffff;
            transition: transform .1s, box-shadow .1s, background .1s;
            display: inline-block;
        }
        .button:hover {
            background: #0B0F19;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #222938;
            vertical-align: top;
        }
        th {
            background: #0F1420;
            text-align: left;
            color: #ffffff;
        }
        tr:hover, td{
            background: rgba(255,255,255,0.02);
        }
        .tag {
            font-size: 12px;
            padding: 3px 8px;
            border: 1px solid #2E3A4B;
            border-radius: 999px;
            background: #2E3A4B;
            color: #9CA3AF;
        }
        .window {
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 14px;
            padding: 20px;
            margin-top: 24px;
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        .header {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        h1 {
            margin: 0;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <header class='header'>
        <h1>Admin Dashboard</h1>
        <nav>
            <a class='button' href='logout.php' style='margin-left:8px;'>Logout</a>
        </nav>
    </header>
    <section class='window'>
        <h2>Inquiries (<?= count($inquiry) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Uses a foreach loop to grab data from the inquiry table and display it in the html table for a clean inquiry look for the admin -->
                <?php foreach($inquiry as $inq): ?>
                    <tr>
                        <td><?= (int)$inq['inquiry_id']?></td>
                        <td><?= htmlspecialchars($inq['name']) ?></td>
                        <td>
                            <div><?= htmlspecialchars($inq['email'])?></div>
                        </td>
                        <td>
                            <?php if (!empty($inq['phone'])): ?>
                            <span class='tag'>📞 <?= htmlspecialchars($inq['phone']) ?></span>
                            <?php else: ?>
                            <span class='tag' style="opacity:.7;">No phone</span>
                            <?php endif; ?>
                        </td>
                        <td style='white-space:pre-wrap'>
                            <!-- Shows line breaks to make the rows look seperated from each other -->
                            <?= nl2br(htmlspecialchars($inq['message'])) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($inq['created_at'])?>
                        </td>
                        <td>
                            <!-- Creates a confirmation window when deleting an inquiry -->
                            <a class='button' href='?del_inquiry=<?= (int)$inq['inquiry_id'] ?>' onclick='return confirm("Delete this inquiry?")'>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
    <section class='window' style='margin-top:24px'>
        <h2>Users (<?= count($user) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Uses a foreach loop to grab data from the users table and display it in the table for a clean inquiry look for the admin -->
                <?php foreach($user as $u): ?>
                    <tr>
                        <td><?= (int)$u['user_id'] ?></td>
                        <td><?= htmlspecialchars($u['name'])?></td>
                        <td><?= htmlspecialchars($u['email'])?></td>
                        <td><span class='tag'><?= htmlspecialchars($u['role'])?></span></td>
                        <td><?= htmlspecialchars($u['created_at'])?></td>
                        <td>
                            <!-- Creates a confirmation window when deleting a user -->
                            <?php if ((int) $u['user_id'] !== (int)current_user()['user_id']):?>
                                <a class='button' href='?del_user=<?= (int)$u['user_id']?>' onclick="return confirm ('Delete this user?')">Delete</a>
                            <?php else:?>
                                <span class="tag">You</span>
                            <?php endif;?>
                        </td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>
        <!-- Displays a note to run a query of making an admin account if you had a manager or someone else who needs admin privilege --> 
        <p style="opacity:.8; margin-top:10px;">To promote another account to admin, update their role in the Database: <code>UPDATE users SET role='admin' WHERE user_id=...;</code></p>
    </section>
</body>
</html>