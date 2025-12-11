<?php require_once 'authorization.php'; ?>
<?php require_once 'database.php'; ?>
<?php login_require(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Us A Message!</title>
    <style>
        body {
            font-family: system-ui, system-ui, -apple-system, Segoe UI,Roboto, Helvetica, Arial, sans-serif;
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
        .inquiry {
            background: #151A24;
            border: 1px solid #222938;
            border-radius: 14px;
            padding: 16px;
            margin-top: 16px;
        }
        .button {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #2E3A4B;
            background: #1F2937;
            color: #ffffff;
            transition: transform .1s, box-shadow .1s, background .1s;
        }
        .button:hover {
            background: #000000;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0,0,0,.35);
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #222938;
            background: #0F1420;
            color: #ffffff;
        }
        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
            color: #ffffff;
        }
        .row {
            display: grid;
            grid-template-columns: 0.48fr 0.48fr;
            column-gap: 4%;
        }

        input, textarea {
            box-sizing: border-box;
            max-width: 100%;
            display: block;
        }
        /* Creates a mobile view by stacking all rows on top of each other as apposed to having the name and email side by side */
        @media (max-width:700px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
        .nav a {
            margin-left: 12px;
        }
    </style>
</head>
<body>
    <!-- Displays the login and logout button as well as the name of who is logged in at the top of the page -->
    <header>
        <h1>Mark's Car Detailing</h1>
        <nav class="nav">
            <?php $u = current_user(); ?>
            <!-- Uses htmlspecialchars() function to return the name of the user logged in from the database -->
            <span>Hi, <?= htmlspecialchars($u['name'])?><?php if (check_admin()) echo ' (admin)'; ?></span>
            <?php if (check_admin()):?> | <a href='administrator.php'>Admin</a><?php endif; ?> | <a href='logout.php'>Logout</a>
        </nav>
    </header>
    <main>
        <div class="inquiry">
            <h2>Mobile car detailing, quick and easy!</h2>
            <p>We come to you for exterior wash, interior deep cleaning, and a waxing that will make your car glow! Have a question? Send us a message - no payment necessary</p>
        </div>
        <div class="inquiry">
            <h3>Send us a message!</h3>
            <!-- Uses a form to submit the inquiry to the database for the admin to see and reach out to people interested -->
            <form action="process_inquiry.php" method="post" novalidate>
                <div class="row">
                    <div>
                        <label for="name">Full Name (required)</label>
                        <input required id="name" name="name" type="text">
                    </div>
                    <div>
                        <label for="email">Email (required)</label>
                        <input required id="email" name="email" type="email">
                    </div>
                </div>
                    <label for="phoneNum">Phone (optional)</label>
                    <input id="phoneNum" name="phoneNum" type="text">
                    <label for="message">How can we help you?</label>
                    <textarea required id="message" name="message" rows="5" placeholder="e.g., Interior deep clean for my SUV next week."></textarea>
                    <div style="margin-top:12px">
                        <button class="button" type="submit">Submit Inquiry</button>
                    </div>
            </form>
        </div>
    </main>
    <footer>
        <p style="opacity:.7">&copy; <?= date('Y'); ?> Mark's Car Detailing</p>
    </footer>
</body>
</html>