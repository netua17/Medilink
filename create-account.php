<?php
session_start();

$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

date_default_timezone_set('Asia/Kolkata');
$_SESSION["date"] = date('Y-m-d');

include("connection.php");

if (empty($_SESSION['personal'])) {
    header('Location: signup.php');
    exit();
}

$personal = $_SESSION['personal'];
$fname = $personal['fname'];
$lname = $personal['lname'];
$name = $fname . ' ' . $lname;
$address = $personal['address'];
$nic = $personal['nic'];
$dob = $personal['dob'];

$error = '';
$emailValue = '';
$teleValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['newemail'] ?? '');
    $tele = trim($_POST['tele'] ?? '');
    $newpassword = $_POST['newpassword'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';
    $emailValue = $email;
    $teleValue = $tele;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^0[0-9]{9}$/', $tele)) {
        $error = 'Enter a mobile number in the format 0712345678.';
    } elseif (strlen($newpassword) < 6) {
        $error = 'Your password needs at least 6 characters.';
    } elseif ($newpassword !== $cpassword) {
        $error = 'The two passwords do not match.';
    } else {
        $check = $database->prepare("select email from webuser where email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $existing = $check->get_result();

        if ($existing->num_rows > 0) {
            $error = 'An account already exists for this email address.';
        } else {
            $insertPatient = $database->prepare("insert into patient(pemail,pname,ppassword,paddress,pnic,pdob,ptel) values(?,?,?,?,?,?,?)");
            $insertPatient->bind_param("sssssss", $email, $name, $newpassword, $address, $nic, $dob, $tele);
            $patientCreated = $insertPatient->execute();

            if ($patientCreated) {
                $insertUser = $database->prepare("insert into webuser(email,usertype) values(?, 'p')");
                $insertUser->bind_param("s", $email);
                $userCreated = $insertUser->execute();

                if ($userCreated) {
                    $_SESSION["user"] = $email;
                    $_SESSION["usertype"] = "p";
                    $_SESSION["username"] = $fname;
                    unset($_SESSION['personal']);

                    header('Location: patient/index.php');
                    exit();
                }
            }

            $error = 'We could not create your account just now. Please try again.';
        }
    }
}

$fullName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8');
$safeTele = htmlspecialchars($teleValue, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Finish creating your secure MediLink patient account.">
    <link rel="icon" type="image/svg+xml" href="img/medilink-icon.svg">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css?v=medilink">
    <link rel="stylesheet" href="css/medilink-theme.css">
    <title>MediLink | Finish your account</title>
</head>
<body>

<main class="auth-shell auth-shell--signup">
    <section class="auth-form-panel" aria-labelledby="account-heading">
        <a class="auth-brand" href="index.php">
            <img src="img/medilink-logo.svg" alt="MediLink">
        </a>

        <div class="auth-form-content">
            <span class="auth-step">Step 2 of 2</span>
            <h1 id="account-heading">One secure <em>sign-in.</em></h1>
            <p class="auth-intro">Almost there. Create the sign-in you will use for every visit, message and appointment.</p>

            <div class="auth-summary">
                <span aria-hidden="true">1</span>
                <div>
                    <strong>Personal details saved</strong>
                    <?php echo $fullName; ?> &middot; Born <?php echo htmlspecialchars($dob, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <div class="auth-error" role="alert">
                    <label class="form-label"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></label>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="auth-form">
                <div class="form-grid">
                    <div class="form-field form-field--full">
                        <label class="form-label" for="newemail">Email address</label>
                        <input class="input-text" type="email" id="newemail" name="newemail" placeholder="you@example.com" autocomplete="email" value="<?php echo $safeEmail; ?>" required>
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="tele">Mobile number</label>
                        <input class="input-text" type="tel" id="tele" name="tele" placeholder="0712345678" inputmode="numeric" pattern="0[0-9]{9}" title="Enter a 10-digit number starting with 0" autocomplete="tel" value="<?php echo $safeTele; ?>" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="newpassword">Password</label>
                        <input class="input-text" type="password" id="newpassword" name="newpassword" placeholder="At least 6 characters" autocomplete="new-password" minlength="6" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="cpassword">Confirm password</label>
                        <input class="input-text" type="password" id="cpassword" name="cpassword" placeholder="Repeat your password" autocomplete="new-password" minlength="6" required>
                    </div>
                </div>

                <div class="auth-actions">
                    <input type="submit" value="Create account" class="login-btn btn-primary btn" style="flex: 1;">
                </div>
            </form>

            <div class="auth-links">
                <a href="signup.php">Edit personal details</a>
                <a href="login.php">Already have an account?</a>
            </div>
        </div>

        <p class="auth-footnote">Your care journey starts here.</p>
    </section>

    <aside class="auth-visual" aria-label="Your secure care portal">
        <div class="visual-topline"><span class="status-dot"></span> STEP TWO &middot; SECURE ACCESS</div>
        <div class="visual-copy">
            <p class="visual-kicker">Almost there &mdash;</p>
            <h2>one portal,<br><em>always yours.</em></h2>
            <p>Every appointment, doctor and care note follows you into one private workspace, ready whenever you need it.</p>
        </div>
        <div class="care-note">
            <span class="care-note-icon" aria-hidden="true">&#10022;</span>
            <div><strong>Role-based access</strong><span>Your records stay in the right hands.</span></div>
            <span class="care-note-arrow" aria-hidden="true">&#8599;</span>
        </div>
        <span class="visual-caption">CARE WITH A HUMAN TOUCH &middot; MEDILINK</span>
    </aside>
</main>

</body>
</html>
