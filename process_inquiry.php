<?php
require_once 'authorization.php';
require_once 'database.php';

// Only allow logged-in users to submit an inquiry
if (!are_logged_in()) {
    header('Location: login.php?return=inquiry.php');
    exit;
}

$user  = current_user();
$email = $user['email']; // canonical email for this account

// Processes only $_POST methods and not $_GET for data protection and redirects back to the inquiry page
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Trim is cutting out any spaces that a user may input by accident and _POST is what sends the data to the DB 
$name    = trim($_POST['name'] ?? $user['name']);
$phone   = trim($_POST['phoneNum'] ?? '');
$message = trim($_POST['message'] ?? '');

// Error handler for missing required inputs (email is guaranteed from account)
if ($name === '' || $message === '') {
    exit('Missing required fields. <a href="index.php">Go back</a>');
}

// Insert into the database
$statement = $pdo->prepare('INSERT INTO inquiries (name, email, phone, message) VALUES (?,?,?,?)');
$statement->execute([$name, $email, $phone, $message]);

// store this email in session
$_SESSION['inquiry_email'] = $email;

// Fetch all inquiries for this email so we can show them in a table
$historyStmt = $pdo->prepare('SELECT name, email, phone, message, created_at FROM inquiries WHERE email = ? ORDER BY created_at DESC');
$historyStmt->execute([$email]);
$inquiries = $historyStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You!</title>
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
            max-width: 900px;
            width: 100%;
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        h2 {
            margin: 0 0 8px 0;
        }
        h3 {
            margin-top: 24px;
            margin-bottom: 8px;
        }
        p {
            margin-top: 4px;
        }
        a {
            color: #EF4444;
            text-decoration: none;
        }
        a:hover {
            color: #DC2626;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 0.9rem;
        }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #222938;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #111827;
            font-weight: 600;
        }
        .table-wrapper {
            margin-top: 12px;
            max-height: 320px;
            overflow-y: auto;
            border-radius: 10px;
            border: 1px solid #222938;
        }
    </style>
</head>
<body>
    <div class="window">
        <h2>Thank you!</h2>
        <p>We have received your inquiry. We will get back to you as soon as we can!</p>
        <p>
            <a href="index.php">Return to the homepage</a> &middot;
        </p>

        <?php if (!empty($inquiries)): ?>
            <h3>Your inquiries for <span style="font-weight:600;"><?php echo htmlspecialchars($email); ?></span></h3>
            <p>You can also view these later from the <strong>Previous Inquiries</strong> tab on the homepage.</p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($inquiries as $inq): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($inq['name']); ?></td>
                            <td><?php echo htmlspecialchars($inq['email']); ?></td>
                            <td><?php echo htmlspecialchars($inq['phone']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($inq['message'])); ?></td>
                            <td><?php echo htmlspecialchars($inq['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No previous inquiries found for this email.</p>
        <?php endif; ?>
    </div>
</body>
</html>
