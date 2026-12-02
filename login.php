<?php
session_start();

$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

include("connection.php");

$error = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['useremail'] ?? '');
    $password = $_POST['userpassword'] ?? '';
    $emailValue = $email;

    if ($email === '' || $password === '') {
        $error = 'Enter your email address and password to continue.';
    } else {
        $lookup = $database->prepare("select usertype from webuser where email=?");
        $lookup->bind_param("s", $email);
        $lookup->execute();
        $account = $lookup->get_result();

        if ($account->num_rows === 1) {
            $utype = $account->fetch_assoc()['usertype'];

            $profiles = array(
                'p' => array('table' => 'patient', 'email' => 'pemail', 'password' => 'ppassword', 'redirect' => 'patient/index.php'),
                'a' => array('table' => 'admin', 'email' => 'aemail', 'password' => 'apassword', 'redirect' => 'admin/index.php'),
                'd' => array('table' => 'doctor', 'email' => 'docemail', 'password' => 'docpassword', 'redirect' => 'doctor/index.php')
            );

            if (isset($profiles[$utype])) {
                $profile = $profiles[$utype];
                $checkSql = "select * from " . $profile['table'] . " where " . $profile['email'] . "=? and " . $profile['password'] . "=?";
                $checker = $database->prepare($checkSql);
                $checker->bind_param("ss", $email, $password);
                $checker->execute();
                $profileMatch = $checker->get_result();

                if ($profileMatch->num_rows === 1) {
                    $_SESSION['user'] = $email;
                    $_SESSION['usertype'] = $utype;

                    header('Location: ' . $profile['redirect']);
                    exit();
                }
            }
        }

        $error = 'Invalid email or password. Please try again.';
    }
}

$safeEmail = htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to your MediLink patient, doctor or administrator workspace.">
    <link rel="icon" type="image/svg+xml" href="img/medilink-icon.svg">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css?v=medilink">
    <link rel="stylesheet" href="css/medilink-theme.css">
    <title>MediLink | Welcome back</title>
</head>
<body>

<main class="auth-shell">
    <section class="auth-form-panel" aria-labelledby="welcome-heading">
        <a class="auth-brand" href="index.php">
            <img src="img/medilink-logo.svg" alt="MediLink">
        </a>

        <div class="auth-form-content">
            <span class="eyebrow">YOUR HEALTH, IN GOOD HANDS</span>
            <h1 id="welcome-heading">Welcome <em>back.</em></h1>
            <p class="auth-intro">Sign in to continue your care journey.</p>

            <form action="" method="POST" class="auth-form">
                <label for="useremail" class="form-label">Email address</label>
                <input type="email" id="useremail" name="useremail" class="form-control" placeholder="you@example.com" autocomplete="email" value="<?php echo $safeEmail; ?>" required>

                <label for="userpassword" class="form-label">Password</label>
                <input type="password" id="userpassword" name="userpassword" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>

                <label class="remember-option" for="basic_checkbox_1">
                    <input type="checkbox" class="form-check-input" id="basic_checkbox_1">
                    <span>Remember my preference</span>
                </label>

                <?php if ($error !== ''): ?>
                    <div class="auth-error" role="alert">
                        <label class="form-label"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></label>
                    </div>
                <?php endif; ?>

                <input type="submit" value="Sign in" class="login-btn btn-primary btn">
            </form>

            <p class="auth-switch">New to MediLink? <a href="signup.php">Create an account <span aria-hidden="true">&rarr;</span></a></p>
            <p class="auth-links" style="justify-content: flex-start; margin-top: 14px;"><a href="index.php">&larr; Back to home</a></p>
        </div>

        <p class="auth-footnote">A little care goes a long way.</p>
    </section>

    <aside class="auth-visual" aria-label="Care that feels personal">
        <div class="visual-topline"><span class="status-dot"></span> CARE, MADE CLOSER</div>
        <div class="visual-copy">
            <p class="visual-kicker">A healthier you,</p>
            <h2>starts with<br><em>being heard.</em></h2>
            <p>Thoughtful care, trusted doctors, and a simpler way to feel your best.</p>
        </div>
        <div class="care-note">
            <span class="care-note-icon" aria-hidden="true">&#10022;</span>
            <div><strong>Here for every step</strong><span>Your wellbeing is always the priority.</span></div>
            <span class="care-note-arrow" aria-hidden="true">&#8599;</span>
        </div>
        <span class="visual-caption">CARE WITH A HUMAN TOUCH &middot; MEDILINK</span>
    </aside>
</main>

</body>
</html>
