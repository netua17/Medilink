<?php
session_start();

$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

date_default_timezone_set('Asia/Kolkata');
$_SESSION["date"] = date('Y-m-d');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $nic = trim($_POST['nic'] ?? '');
    $dob = trim($_POST['dob'] ?? '');

    if ($fname === '' || $lname === '' || $address === '' || $nic === '' || $dob === '') {
        $error = 'Please complete every field before continuing.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || strtotime($dob) === false) {
        $error = 'Please enter a valid date of birth.';
    } elseif (strtotime($dob) > time()) {
        $error = 'Date of birth cannot be in the future.';
    } else {
        $_SESSION["personal"] = array(
            'fname' => $fname,
            'lname' => $lname,
            'address' => $address,
            'nic' => $nic,
            'dob' => $dob
        );

        header("Location: create-account.php");
        exit();
    }
}

$personal = $_SESSION['personal'] ?? array();
$value = function ($key) use ($personal) {
    $raw = $_POST[$key] ?? $personal[$key] ?? '';
    return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
};
$maxDob = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create your MediLink patient account and start booking care in minutes.">
    <link rel="icon" type="image/svg+xml" href="img/medilink-icon.svg">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css?v=medilink">
    <link rel="stylesheet" href="css/medilink-theme.css">
    <title>MediLink | Create your account</title>
</head>
<body>

<main class="auth-shell auth-shell--signup">
    <section class="auth-form-panel" aria-labelledby="signup-heading">
        <a class="auth-brand" href="index.php">
            <img src="img/medilink-logo.svg" alt="MediLink">
        </a>

        <div class="auth-form-content">
            <span class="auth-step">Step 1 of 2</span>
            <h1 id="signup-heading">Let's get <em>started.</em></h1>
            <p class="auth-intro">Tell us a little about you. Your details stay private and are only used to set up your care profile.</p>

            <?php if ($error !== ''): ?>
                <div class="auth-error" role="alert">
                    <label class="form-label"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></label>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="auth-form">
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="fname">First name</label>
                        <input class="input-text" type="text" id="fname" name="fname" placeholder="Ayaan" autocomplete="given-name" value="<?php echo $value('fname'); ?>" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="lname">Last name</label>
                        <input class="input-text" type="text" id="lname" name="lname" placeholder="Khan" autocomplete="family-name" value="<?php echo $value('lname'); ?>" required>
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="address">Home address</label>
                        <input class="input-text" type="text" id="address" name="address" placeholder="Street, city, postal code" autocomplete="street-address" value="<?php echo $value('address'); ?>" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="nic">NIC number</label>
                        <input class="input-text" type="text" id="nic" name="nic" placeholder="Your NIC number" value="<?php echo $value('nic'); ?>" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="dob">Date of birth</label>
                        <input class="input-text" type="date" id="dob" name="dob" max="<?php echo $maxDob; ?>" value="<?php echo $value('dob'); ?>" required>
                    </div>
                </div>

                <div class="auth-actions">
                    <input type="reset" value="Reset" class="login-btn login-btn--ghost btn">
                    <input type="submit" value="Continue" class="login-btn btn-primary btn">
                </div>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Sign in <span aria-hidden="true">&rarr;</span></a></p>
        </div>

        <p class="auth-footnote">Care starts with the little details.</p>
    </section>

    <aside class="auth-visual" aria-label="Care that knows you">
        <div class="visual-topline"><span class="status-dot"></span> STEP ONE &middot; ABOUT YOU</div>
        <div class="visual-copy">
            <p class="visual-kicker">Care begins with</p>
            <h2>knowing<br><em>you.</em></h2>
            <p>A few details now save time later. Your profile keeps every visit, doctor and care note in one calm place.</p>
        </div>
        <div class="care-note">
            <span class="care-note-icon" aria-hidden="true">&#10022;</span>
            <div><strong>Private by design</strong><span>Only your care team can see your profile.</span></div>
            <span class="care-note-arrow" aria-hidden="true">&#8599;</span>
        </div>
        <span class="visual-caption">CARE WITH A HUMAN TOUCH &middot; MEDILINK</span>
    </aside>
</main>

</body>
</html>
