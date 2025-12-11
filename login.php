<?php
require_once 'authorization.php';
require_once 'database.php';

if (are_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

// Ensures the use of $_POST statements for inputting data into the DB for user information
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    // $statement variable used to make sure the login information we enter is correct and inside of the database
    // Searches by email first and then connects all other data to the email sicne it is unique
    // Searches by email for quicker searches, since email is directly used for login, no one knows their user_id
    $statement = $pdo->prepare('SELECT user_id, name, email, password_hash, role FROM users WHERE email=? LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();

    // Checks if the user information when logging in has a valid row in the user table in the DB
    // If it isnt valid it displays the error that it is invalid email or password and then to try again
    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user'] = $user;
        // Checks if the account is an admin account or standard user and redirects accordingly when logging in
        header('Location: ' . (check_admin() ? 'administrator.php' : 'index.php'));
        exit;
    } else {
        $error = 'Invalid email or password, please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        /* Selector for the placeholder text and once the text boxes are clicked on */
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
        <h2>Login</h2>
        <!-- Displays the erorr handler that was created at the top of the file for the users to see -->
        <!-- if the information they input is valid or if they need to try again -->
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Email</label><input type="email" name="email" required>
            <label>Password</label><input type="password" name="password" required>
            <button class="button" type="submit">Login</button>
        </form>
        <p style="margin-top:10px">Don't have an account? <a href="register.php">Create one here</a></p>
    </div>
</body>
</html>