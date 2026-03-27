<?php
/*
|--------------------------------------------------------------------------
| LOGIN PAGE
|--------------------------------------------------------------------------
| This is a template for administrator or staff login.
|
| It does not authenticate users yet.
| Later, students can:
| - check submitted username/email and password
| - use sessions
| - protect admin pages
*/
include '../includes/db.php';
include '../includes/header.php';

$error = '';

// If already logged in go straight to the dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = htmlspecialchars(trim($_POST['login_email']    ?? ''));
    $password = $_POST['login_password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {

        $safe_username = mysqli_real_escape_string($conn, $username);

        $result = mysqli_query($conn,
            "SELECT AdminID, Username, Password FROM Admins
             WHERE Username = '$safe_username'"
        );

        $admin = mysqli_fetch_assoc($result);

        // password_verify checks the entered password against the stored hash
        if ($admin && password_verify($password, $admin['Password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $admin['Username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Incorrect username or password. Please try again.';
        }
    }
}
?>

<main id="main-content" class="section">
    <div class="container">
        <div style="max-width: 480px; margin: 0 auto;">

            <div class="section-heading" style="text-align: center;">
                <p class="eyebrow">Access Portal</p>
                <h2>Admin Login</h2>
                <p>This area is for authorised administrators only.</p>
            </div>

            <!--
                For now, the form points to admin-dashboard.php
                just to demonstrate page flow.
                In a real project, students should submit to PHP logic first.
            -->
            <form class="card form-card" action="login.php" method="post">

                <?php if ($error !== ''): ?>
                    <p style="color: var(--danger); font-size: 0.9rem; margin-bottom: 1rem;">
                        <?php echo $error; ?>
                    </p>
                <?php endif; ?>

                <div class="form-group">
                    <label for="login_email">Email or username</label>
                    <input
                        type="text"
                        id="login_email"
                        name="login_email"
                        placeholder="Enter your email or username"
                        value="<?php echo isset($_POST['login_email']) ? htmlspecialchars($_POST['login_email']) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input
                        type="password"
                        id="login_password"
                        name="login_password"
                        placeholder="Enter your password"
                    >
                </div>

                <!--
                    This row uses two aligned items:
                    - remember me checkbox on the left
                    - forgot password link on the right
                -->
                <div class="checkbox-row between">
                    <div>
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#">Forgot password?</a>
                </div>

                <button class="btn btn-primary" type="submit" style="width: 100%;">Login</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>