
<?php
// this php file is not being used in the website as of current. This is here if the site is ever hosted on a non-static web hoster and we want to use a php backend.
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}


$users = [
    'guest' => '$2y$10$P6eeBl3jgSH.Mm2xlQgONO4A6b08zGcMoGdpeTrDFtEqjOumcJjOG',
    'agent2cj' => '$2y$10$qhHEv1S/rlgcd8sQJ1YNUOo6HYK9evQkHbnnl0MSQ.ZVXqVfpz21S',
    'searfire' => '$2y$10$6UefqWGkSq0JEz2f3L04S.Rzz16UqBPqMceULWFylflmJlXUDhQ9.'
    'makokun' => '$2y$10$foVGLOiNnshe0xdjdlmF4ul7GbVEDNdrTlj134Lbikb/1UZ4xk1K6'
];

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (array_key_exists($username, $users) && password_verify($password, $users[$username])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        header("Location: login.php");
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <style>
        * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body {
            background-color: #f4f4f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #18181b;
        }
        .card {
            background: #ffffff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 340px;
        }
        h2 { margin: 0 0 1.25rem; font-size: 1.25rem; font-weight: 600; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.875rem; margin-bottom: 0.375rem; color: #52525b; }
        input {
            width: 100%;
            padding: 0.625rem 0.75rem;
            border: 1px solid #d4d4d8;
            border-radius: 6px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus { border-color: #18181b; }
        button, .btn {
            display: block;
            width: 100%;
            padding: 0.65rem;
            background: #18181b;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            margin-top: 0.5rem;
        }
        button:hover, .btn:hover { background: #27272a; }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.6rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        .welcome { text-align: center; font-size: 0.95rem; color: #52525b; margin-bottom: 1.5rem; }
    </style>
</head>
<body>

<div class="card">
    <?php if (isset($_SESSION['user'])): ?>
        <h2>Welcome back</h2>
        <p class="welcome">Signed in as <strong><?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        <a href="?logout=1" class="btn">Sign Out</a>
    <?php else: ?>
        <h2>Sign In</h2>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Continue</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
