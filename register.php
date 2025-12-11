<?php
require_once 'authorization.php';
require_once 'database.php';

$error = '';
$name = $email = $pass = '';

// Once it checks to make sure the method of updating the DB is $_POST
// Assign the inputted data to their respective variable to upload to the DB
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
}
if ($name === '' || $email === '' || $pass === '') {
    $error = 'Please enter information into all fields';
} else {
    // Make sure the email is unique and isnt reused
    // $pdo is used as the connection from php to the DB in order to fully input or grab data
    $exists = $pdo->prepare('SELECT user_id AS id FROM users WHERE email=? LIMIT 1');
    $exists->execute([$email]);

    // Error handler for duplicate emails or else we hash the password for security then input into the DB
    if ($exists->fetch()) {
        $error = 'There is already an account with this email.';
    } else {
        $hash_pass = password_hash($pass, PASSWORD_DEFAULT);
        $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,"user")');
        $statement->execute([$name, $email, $hash_pass]);

        // Allowing auto login once the account is created
        $_SESSION['user'] = [
            'id' => $pdo->lastInsertId(),
            'name' => $name,
            'email' => $email,
            'role' => 'user'
        ];
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Creation</title>
    <style>
        body {
            font-family: system-ui;
            background: #000000;
            color: #ffffff;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .window {
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 14px;
            padding: 24px;
            min-width: 320px;
            max-width: 420px;
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #222938;
            background: #0F1420;
            color: #ffffff;
            margin-top: 6px;
        }
        input::placeholder {
            color: #9CA3AF;
        }
        input:focus {
            outline: none;
            border-color: #2E3A4B;
            box-shadow: 0 0 0 3px rgba(239,68,68,.15);
        }
        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
            color: #ffffff;
        }
        .button {
            margin-top: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #2E3A4B;
            background: #1F2937;
            color: #ffffff;
            cursor: pointer;
            transition: transform .1s, box-shadow .1s, background .1s;
        }
        .button:hover {
            background: #0B0F19;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        a {
            color: #EF4444;
            text-decoration: none;
        }
        a:hover {
            color: #DC2626;
            text-decoration: underline;
        }
        .error {
            color: #FCA5A5;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="window">
        <h2>Create Your Account:</h2>
        <!-- Displays that there is already an account with this email and to try again -->
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Name</label><input name="name" required value="<?= htmlspecialchars($name) ?>">
            <label>Email</label><input type="email" name="email" required value="<?= htmlspecialchars($email) ?>">
            <label>Password</label><input type="password" name="password" minlength="6" required>
            <button class="button" type="submit">Register</button>
        </form>
        <p style="margin-top:10px">Already registered? <a href="login.php">Login Here</a></p>
    </div>
</body>
</html>