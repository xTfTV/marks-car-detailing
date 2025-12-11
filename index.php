<?php require_once 'authorization.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark's Car Detailing</title>
    <style>
        body {
            font-family: system-ui;
            margin: 0;
            background: #000000;
            color: #ffffff;
        }
        header, main, footer {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        a {
            color: #EF4444;
            text-decoration: none;
        }
        a:hover {
            color: #DC2626;
            text-decoration: underline;
        }
        .window {
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 14px;
            padding: 20px;
            margin-top: 24px;
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        .button {
            display: inline-block;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #2E3A4B;
            background: #1F2937;
            color: #ffffff;
            transition: transform 1s, box-shadow 1s, background 1s;
        }
        .button:hover {
            background: #0B0F19;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        .muted_look {
            color: #9CA3AF;
        }
        .nav a {
            margin-left: 12px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Mark's Car Detailing</h1>
        <nav class='nav'>
        <!-- This is another check to continue to display who is signed into the form as well as check if they are the admin to redirect to the admin page -->
            <?php if (are_logged_in()): $user = current_user();?>
            <span>Hi, <?= htmlspecialchars($user['name'])?><?php if (check_admin()) echo ' (admin)'; ?></span>
            <?php if(check_admin()):?> | <a href='administrator.php'>Admin</a><?php endif;?>
                  <a href="inquiry_summary.php">Previous Inquiry</a>
                | <a href='inquiry.php'>Send Inquiry</a>
                | <a href='logout.php'>Logout</a>
            <?php else:?>
                <!-- This is what transfers the user to either creating an account if they need one -->
                <!-- Or to send an inquiry once they are signed in with a valid account from the DB -->
                <a href='login.php?return=inquiry.php'>Login</a> | <a href='register.php'>Create Account</a>
            <?php endif;?>
        </nav>
    </header>
    <main>
        <section class='window'>
            <h2>About Us</h2>
            <p>
                We are a local car detailing service from Central New Jersey that will come to you and take great care of your car's interior and exterior by offering
                deep interior cleans, affordable exterior wash and premium car waxing, all at an affordable price!
            </p>
            <p class='muted_look'>
                Have any questions about pricing or would like to book an appointment? 
            </p>
            <!-- Creates the buttons for signing in or creating the account at the bottom of the about section -->
            <?php if (!are_logged_in()): ?>
                <a class='button' href="login.php?return=inquiry.php">Login to submit an inquiry!</a>
                <span style='margin-left:8px;'>or <a href="register.php">Create an account here</a></span>
            <?php else:?>
                <a class='button' href='inquiry.php'>Go to the form to submit an inquiry</a>
            <?php endif;?>
        </section>
    </main>
    <footer>
        <p style='opacity:.7'>&copy; <?= date('Y'); ?>  Mark's Car Detailing</p>
    </footer>
</body>
</html>