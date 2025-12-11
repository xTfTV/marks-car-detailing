<?php
require_once 'authorization.php';
require_once 'database.php';

// Only allow access if logged in
if (!are_logged_in()) {
    header('Location: login.php?return=inquiry_summary.php');
    exit;
}

// Always use the logged-in user's account email
$user  = current_user();
$email = $user['email'];

// Fetch all inquiries for this email
$stmt = $pdo->prepare('SELECT name, email, phone, message, created_at FROM inquiries WHERE email = ? ORDER BY created_at DESC');
$stmt->execute([$email]);
$inquiries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Inquiry Summary</title>
    <style>
        body {
            font-family: system-ui;
            background: #000000;
            color: #ffffff;
            display: grid;
            place-items: center;
            min-height: 100vh;
        }
        .window {
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 14px;
            padding: 24px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        h2 {
            margin: 0 0 12px 0;
        }
        p {
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            font-size: 0.9rem;
        }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #222938;
            text-align: left;
            vertical-align: top;
        }
        th {
            font-weight: 600;
            background: #111827;
        }
        a {
            color: #EF4444;
            text-decoration: none;
        }
        a:hover {
            color: #DC2626;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="window">
        <h2>Your inquiries</h2>
        <p>Below are your inquiries associated with <strong><?php echo htmlspecialchars($email); ?></strong>.</p>

        <?php if (count($inquiries) === 0): ?>
            <p>No inquiries found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($inquiries as $inq): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($inq['name']); ?></td>
                        <td><?php echo htmlspecialchars($inq['email']); ?></td>
                        <td><?php echo htmlspecialchars($inq['phone']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($inq['message'])); ?></td>
                        <td><?php echo htmlspecialchars($inq['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p style="margin-top:16px;">
            <a href="index.php">Return to the homepage</a>
        </p>
    </div>
</body>
</html>
