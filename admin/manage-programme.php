<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include 'includes/db.php';
include 'includes/header.php';

$errors  = [];
$success = '';

// Get the programme ID from the URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo '<p style="padding:2rem">No programme selected. <a href="admin-dashboard.php">Go back</a></p>';
    include 'includes/footer.php';
    exit;
}

// Handle the edit form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $programme_name  = htmlspecialchars(trim($_POST['programme_name']        ?? ''));
    $programme_level = (int)($_POST['programme_level']                       ?? 0);
    $programme_desc  = htmlspecialchars(trim($_POST['programme_description'] ?? ''));

    if ($programme_name === '') {
        $errors[] = 'Programme name is required.';
    }
    if ($programme_level === 0) {
        $errors[] = 'Please select a level.';
    }

    if (empty($errors)) {
        $safe_name = mysqli_real_escape_string($conn, $programme_name);
        $safe_desc = mysqli_real_escape_string($conn, $programme_desc);

        mysqli_query($conn,
            "UPDATE Programmes
             SET ProgrammeName = '$safe_name',
                 LevelID       = $programme_level,
                 Description   = '$safe_desc'
             WHERE ProgrammeID = $id"
        );
        $success = 'Programme updated successfully.';
    }
}

// Load the current programme data
$result    = mysqli_query($conn, "SELECT * FROM Programmes WHERE ProgrammeID = $id");
$programme = mysqli_fetch_assoc($result);

if (!$programme) {
    echo '<p style="padding:2rem">Programme not found. <a href="admin-dashboard.php">Go back</a></p>';
    include 'includes/footer.php';
    exit;
}

// Load levels for the dropdown
$levels_result = mysqli_query($conn, "SELECT LevelID, LevelName FROM Levels");
?>

<main id="main-content" class="section">
    <div class="container narrow">
        <div class="section-heading">
            <p class="eyebrow">Admin Area</p>
            <h2>Edit Programme</h2>
            <p><a href="admin-dashboard.php">← Back to dashboard</a></p>
        </div>

        <?php if ($success !== ''): ?>
            <div class="card" style="border-color: #1a7f37; background: #f0fff4; margin-bottom: 1.5rem;">
                <p style="color: #1a7f37; margin: 0;"><?php echo $success; ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="card" style="border-color: var(--danger); margin-bottom: 1.5rem;">
                <?php foreach ($errors as $err): ?>
                    <p style="color: var(--danger); margin: 0;"><?php echo $err; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="card form-card" action="manage-programme.php?id=<?php echo $id; ?>" method="post">

            <div class="form-group">
                <label for="programme_name">Programme name</label>
                <input
                    type="text"
                    id="programme_name"
                    name="programme_name"
                    value="<?php echo htmlspecialchars($programme['ProgrammeName']); ?>"
                >
            </div>

            <div class="form-group">
                <label for="programme_level">Level</label>
                <select id="programme_level" name="programme_level">
                    <option value="0">-- Select a level --</option>
                    <?php while ($level = mysqli_fetch_assoc($levels_result)): ?>
                        <option
                            value="<?php echo $level['LevelID']; ?>"
                            <?php echo $level['LevelID'] == $programme['LevelID'] ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($level['LevelName']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="programme_description">Description</label>
                <textarea id="programme_description" name="programme_description" rows="5"><?php echo htmlspecialchars($programme['Description']); ?></textarea>
            </div>

            <div class="button-group">
                <button class="btn btn-primary" type="submit">Save Changes</button>
                <a class="btn btn-outline" href="admin-dashboard.php">Cancel</a>
            </div>

        </form>
    </div>
</main>

<?php include 'includes/footer.php'; ?>