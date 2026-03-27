<?php
/*
|--------------------------------------------------------------------------
| REGISTER INTEREST FORM
|--------------------------------------------------------------------------
| This page is a template for the student interest form.
|
| Later, students can:
| - validate the form
| - sanitize the form input
| - store the data in the database
| - show success or error messages
*/
include '../includes/db.php';
include '../includes/header.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Clean up the input — remove extra spaces and stop XSS attacks
    $student_name = htmlspecialchars(trim($_POST['student_name'] ?? ''));
    $email        = htmlspecialchars(trim($_POST['email']        ?? ''));
    $programme_id = (int)($_POST['programme_id'] ?? 0);
    $consent      = isset($_POST['consent']);

    // Check the name is not empty
    if ($student_name === '') {
        $errors['student_name'] = 'Please enter your full name.';
    }

    // Check the email is not empty and looks like a real email
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Check a programme was actually selected
    if ($programme_id === 0) {
        $errors['programme_id'] = 'Please select a programme.';
    }

    // Consent is required because we are storing personal contact details
    if (!$consent) {
        $errors['consent'] = 'You must agree to be contacted before submitting.';
    }

    if (empty($errors)) {

        $safe_name  = mysqli_real_escape_string($conn, $student_name);
        $safe_email = mysqli_real_escape_string($conn, $email);

        // Check if this email has already registered for this programme
        $check = mysqli_query($conn,
            "SELECT InterestID FROM InterestedStudents
             WHERE Email = '$safe_email' AND ProgrammeID = $programme_id"
        );

        if (mysqli_num_rows($check) > 0) {
            $errors['duplicate'] = 'You have already registered your interest in this programme.';
        } else {
            $sql = "INSERT INTO InterestedStudents (ProgrammeID, StudentName, Email)
                    VALUES ($programme_id, '$safe_name', '$safe_email')";

            if (mysqli_query($conn, $sql)) {
                $success = true;
            } else {
                $errors['db'] = 'Something went wrong. Please try again.';
            }
        }
    }
}

// Load all programmes from the database for the dropdown
$programmes_result = mysqli_query($conn,
    "SELECT ProgrammeID, ProgrammeName FROM Programmes
     WHERE Published = 1 ORDER BY ProgrammeName ASC"
);
?>

<main id="main-content" class="section">
    <div class="container narrow">
        <div class="section-heading">
            <p class="eyebrow">Student Form</p>
            <h2>Register your interest</h2>
        </div>

        <?php if ($success): ?>
            <div class="card" style="border-color: #1a7f37; background: #f0fff4;">
                <h3 style="color: #1a7f37; margin-top: 0;">Interest registered!</h3>
                <p>Thank you. We will be in touch about your chosen programme.</p>
                <a class="btn btn-primary" href="programmes.php">Browse more programmes</a>
            </div>

        <?php else: ?>
            <form class="card form-card" action="interest-form.php" method="post">

                <div class="form-group">
                    <label for="student_name">Full name</label>
                    <input
                        type="text"
                        id="student_name"
                        name="student_name"
                        placeholder="Enter your full name"
                        value="<?php echo isset($_POST['student_name']) ? htmlspecialchars($_POST['student_name']) : ''; ?>"
                    >
                    <?php if (isset($errors['student_name'])): ?>
                        <p style="color: var(--danger); margin: 0.25rem 0 0; font-size: 0.9rem;">
                            <?php echo $errors['student_name']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <p style="color: var(--danger); margin: 0.25rem 0 0; font-size: 0.9rem;">
                            <?php echo $errors['email']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Programmes loaded from the database, not hardcoded -->
                <div class="form-group">
                    <label for="programme_id">Choose a programme</label>
                    <select id="programme_id" name="programme_id">
                        <option value="0">-- Select a programme --</option>
                        <?php while ($prog = mysqli_fetch_assoc($programmes_result)): ?>
                            <option
                                value="<?php echo $prog['ProgrammeID']; ?>"
                                <?php echo (isset($_POST['programme_id']) && $_POST['programme_id'] == $prog['ProgrammeID']) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($prog['ProgrammeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if (isset($errors['programme_id'])): ?>
                        <p style="color: var(--danger); margin: 0.25rem 0 0; font-size: 0.9rem;">
                            <?php echo $errors['programme_id']; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!--
                    The consent checkbox is useful because the scenario involves
                    collecting personal contact details for communication.
                -->
                <div class="checkbox-row">
                    <input
                        type="checkbox"
                        id="consent"
                        name="consent"
                        <?php echo isset($_POST['consent']) ? 'checked' : ''; ?>
                    >
                    <label for="consent">I agree to be contacted about this programme.</label>
                </div>
                <?php if (isset($errors['consent'])): ?>
                    <p style="color: var(--danger); margin: -0.5rem 0 0.5rem; font-size: 0.9rem;">
                        <?php echo $errors['consent']; ?>
                    </p>
                <?php endif; ?>

                <?php if (isset($errors['duplicate'])): ?>
                    <p style="color: var(--danger); font-size: 0.9rem;">
                        <?php echo $errors['duplicate']; ?>
                    </p>
                <?php endif; ?>

                <?php if (isset($errors['db'])): ?>
                    <p style="color: var(--danger); font-size: 0.9rem;">
                        <?php echo $errors['db']; ?>
                    </p>
                <?php endif; ?>

                <button class="btn btn-primary" type="submit">Submit Interest</button>
            </form>

        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>