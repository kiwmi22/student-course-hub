<?php
/*
|--------------------------------------------------------------------------
| WITHDRAW INTEREST FORM
|--------------------------------------------------------------------------
| This page lets a student stop receiving information about a programme.
|
| This matches the coursework idea that students should be able to
| manage or withdraw their interest.
*/
include '../includes/db.php';
include '../includes/header.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $email        = htmlspecialchars(trim($_POST['withdraw_email'] ?? ''));
    $programme_id = (int)($_POST['withdraw_programme'] ?? 0);

    // Validate email
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate programme selection
    if ($programme_id === 0) {
        $errors['programme'] = 'Please select a programme.';
    }

    if (empty($errors)) {

        $safe_email = mysqli_real_escape_string($conn, $email);

        // Check if a matching record actually exists first
        $check = mysqli_query($conn,
            "SELECT InterestID FROM InterestedStudents
             WHERE Email = '$safe_email' AND ProgrammeID = $programme_id"
        );

        if (mysqli_num_rows($check) === 0) {
            $errors['not_found'] = 'We could not find a registration with that email and programme.';
        } else {
            $delete = mysqli_query($conn,
                "DELETE FROM InterestedStudents
                 WHERE Email = '$safe_email' AND ProgrammeID = $programme_id"
            );

            if ($delete) {
                $success = true;
            } else {
                $errors['db'] = 'Something went wrong. Please try again.';
            }
        }
    }
}

// Load programmes for the dropdown
$programmes_result = mysqli_query($conn,
    "SELECT ProgrammeID, ProgrammeName FROM Programmes
     WHERE Published = 1 ORDER BY ProgrammeName ASC"
);
?>

<main id="main-content" class="section">
    <div class="container narrow">
        <div class="section-heading">
            <p class="eyebrow">Student Form</p>
            <h2>Withdraw interest</h2>
        </div>

        <?php if ($success): ?>
            <div class="card" style="border-color: #1a7f37; background: #f0fff4;">
                <h3 style="color: #1a7f37; margin-top: 0;">Interest withdrawn.</h3>
                <p>Your registration has been removed. You will no longer receive communications about this programme.</p>
                <a class="btn btn-outline" href="programmes.php">Browse programmes</a>
            </div>

        <?php else: ?>
            <form class="card form-card" action="withdraw-interest.php" method="post">

                <div class="form-group">
                    <label for="withdraw_email">Email address</label>
                    <input
                        type="email"
                        id="withdraw_email"
                        name="withdraw_email"
                        placeholder="Enter the email you used before"
                        value="<?php echo isset($_POST['withdraw_email']) ? htmlspecialchars($_POST['withdraw_email']) : ''; ?>"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <p style="color: var(--danger); margin: 0.25rem 0 0; font-size: 0.9rem;">
                            <?php echo $errors['email']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Programmes from the database -->
                <div class="form-group">
                    <label for="withdraw_programme">Programme</label>
                    <select id="withdraw_programme" name="withdraw_programme">
                        <option value="0">-- Select a programme --</option>
                        <?php while ($prog = mysqli_fetch_assoc($programmes_result)): ?>
                            <option
                                value="<?php echo $prog['ProgrammeID']; ?>"
                                <?php echo (isset($_POST['withdraw_programme']) && $_POST['withdraw_programme'] == $prog['ProgrammeID']) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($prog['ProgrammeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if (isset($errors['programme'])): ?>
                        <p style="color: var(--danger); margin: 0.25rem 0 0; font-size: 0.9rem;">
                            <?php echo $errors['programme']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if (isset($errors['not_found'])): ?>
                    <p style="color: var(--danger); font-size: 0.9rem;">
                        <?php echo $errors['not_found']; ?>
                    </p>
                <?php endif; ?>

                <?php if (isset($errors['db'])): ?>
                    <p style="color: var(--danger); font-size: 0.9rem;">
                        <?php echo $errors['db']; ?>
                    </p>
                <?php endif; ?>

                <button class="btn btn-danger" type="submit">Withdraw Interest</button>
            </form>

        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>