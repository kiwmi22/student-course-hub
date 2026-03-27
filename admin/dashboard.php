<?php
/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD TEMPLATE
|--------------------------------------------------------------------------
| This page is only a visual mock-up of the admin area.
|
| It helps students imagine how the back-office part of the project
| could look after login has been implemented.
*/
include '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action          = $_POST['action']              ?? '';
    $programme_id    = (int)($_POST['programme_id']  ?? 0);
    $programme_name  = htmlspecialchars(trim($_POST['programme_name']        ?? ''));
    $programme_level = (int)($_POST['programme_level']                       ?? 0);
    $programme_desc  = htmlspecialchars(trim($_POST['programme_description'] ?? ''));

    // --- ADD a new programme ---
    if ($action === 'add') {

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
                "INSERT INTO Programmes (ProgrammeName, LevelID, Description, Published)
                 VALUES ('$safe_name', $programme_level, '$safe_desc', 0)"
            );
            $success = 'Programme added successfully. It is unpublished by default.';
        }

    // --- DELETE a programme ---
    } elseif ($action === 'delete' && $programme_id > 0) {

        mysqli_query($conn, "DELETE FROM Programmes WHERE ProgrammeID = $programme_id");
        $success = 'Programme deleted.';

    // --- PUBLISH or UNPUBLISH ---
    } elseif ($action === 'publish' && $programme_id > 0) {

        mysqli_query($conn, "UPDATE Programmes SET Published = 1 WHERE ProgrammeID = $programme_id");
        $success = 'Programme published.';

    } elseif ($action === 'unpublish' && $programme_id > 0) {

        mysqli_query($conn, "UPDATE Programmes SET Published = 0 WHERE ProgrammeID = $programme_id");
        $success = 'Programme unpublished.';

    // --- REMOVE a student registration ---
    } elseif ($action === 'remove_interest') {

        $interest_id = (int)($_POST['interest_id'] ?? 0);
        if ($interest_id > 0) {
            mysqli_query($conn, "DELETE FROM InterestedStudents WHERE InterestID = $interest_id");
            $success = 'Registration removed.';
        }
    }
}

// Real counts from the database
$total_programmes = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM Programmes")
)['total'];

$total_modules = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM Modules")
)['total'];

$total_interested = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM InterestedStudents")
)['total'];

// All programmes for the management table
$all_programmes = mysqli_query($conn,
    "SELECT p.ProgrammeID, p.ProgrammeName, p.Published, l.LevelName
     FROM Programmes p
     JOIN Levels l ON p.LevelID = l.LevelID
     ORDER BY p.ProgrammeName ASC"
);

// Levels for the add form dropdown
$levels_result = mysqli_query($conn, "SELECT LevelID, LevelName FROM Levels");

// Mailing list with InterestID for remove button
$mailing_list = mysqli_query($conn,
    "SELECT i.InterestID, i.StudentName, i.Email, p.ProgrammeName, i.RegisteredAt
     FROM InterestedStudents i
     JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
     ORDER BY i.RegisteredAt DESC"
);
?>

<main id="main-content" class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Admin Area</p>
            <h2>Dashboard</h2>
            <p>
                Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>.
            </p>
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

        <!--
            Statistic cards:
            These are fake values for now.
            Later, students can count real rows from the database.
        -->
        <div class="grid grid-3">
            <article class="card stat-card">
                <h3><?php echo $total_programmes; ?></h3>
                <p>Total Programmes</p>
            </article>
            <article class="card stat-card">
                <h3><?php echo $total_modules; ?></h3>
                <p>Total Modules</p>
            </article>
            <article class="card stat-card">
                <h3><?php echo $total_interested; ?></h3>
                <p>Interested Students</p>
            </article>
        </div>

        <div class="grid grid-2 dashboard-grid">

            <!--
                Programme management form:
                This is only a design placeholder.
                It shows where add/edit actions could later go.
            -->
            <section class="card">
                <h3>Add New Programme</h3>
                <form action="dashboard.php" method="post">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label for="programme_name">Programme name</label>
                        <input type="text" id="programme_name" name="programme_name" placeholder="Enter programme name">
                    </div>

                    <div class="form-group">
                        <label for="programme_level">Level</label>
                        <select id="programme_level" name="programme_level">
                            <option value="0">-- Select a level --</option>
                            <?php while ($level = mysqli_fetch_assoc($levels_result)): ?>
                                <option value="<?php echo $level['LevelID']; ?>">
                                    <?php echo htmlspecialchars($level['LevelName']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="programme_description">Description</label>
                        <textarea id="programme_description" name="programme_description" rows="4" placeholder="Enter description"></textarea>
                    </div>

                    <div class="button-group">
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>
            </section>

            <!--
                Mailing list preview:
                This table matches the coursework idea of collecting contact details
                for students interested in programmes.
            -->
            <section class="card">
                <h3 style="display: flex; justify-content: space-between; align-items: center;">
                    Mailing List
                    <a href="export-mailing-list.php" class="btn btn-outline small">Export CSV</a>
                </h3>
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Programme</th>
                                <th>Registered</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($mailing_list) === 0): ?>
                                <tr>
                                    <td colspan="5">No students have registered interest yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php while ($row = mysqli_fetch_assoc($mailing_list)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['StudentName']); ?></td>
                                        <td><?php echo htmlspecialchars($row['Email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['ProgrammeName']); ?></td>
                                        <td><?php echo htmlspecialchars($row['RegisteredAt']); ?></td>
                                        <td>
                                            <form action="dashboard.php" method="post" style="display:inline;"
                                                  onsubmit="return confirm('Remove this registration?');">
                                                <input type="hidden" name="action" value="remove_interest">
                                                <input type="hidden" name="interest_id" value="<?php echo $row['InterestID']; ?>">
                                                <button class="btn btn-danger small" type="submit">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>

        <!-- Manage Modules link -->
        <div class="card" style="margin-top: 1.5rem;">
            <h3>Manage Modules
                <a href="manage-modules.php" class="btn btn-outline small" style="float: right;">Add / Edit Modules</a>
            </h3>
        </div>

        <!-- All programmes with publish/unpublish and delete controls -->
        <div class="card" style="margin-top: 1.5rem;">
            <h3>Manage Programmes</h3>
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Programme</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($prog = mysqli_fetch_assoc($all_programmes)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prog['ProgrammeName']); ?></td>
                                <td><?php echo htmlspecialchars($prog['LevelName']); ?></td>
                                <td>
                                    <?php if ($prog['Published']): ?>
                                        <span style="color: #1a7f37; font-weight: 700;">Published</span>
                                    <?php else: ?>
                                        <span style="color: var(--text-soft);">Unpublished</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="button-group">

                                        <!-- Edit button goes to a dedicated edit page -->
                                        <a class="btn btn-outline small" href="manage-programme.php?id=<?php echo $prog['ProgrammeID']; ?>">Edit</a>

                                        <!-- Publish or unpublish depending on current status -->
                                        <?php if ($prog['Published']): ?>
                                            <form action="dashboard.php" method="post" style="display:inline;">
                                                <input type="hidden" name="action" value="unpublish">
                                                <input type="hidden" name="programme_id" value="<?php echo $prog['ProgrammeID']; ?>">
                                                <button class="btn btn-outline small" type="submit">Unpublish</button>
                                            </form>
                                        <?php else: ?>
                                            <form action="dashboard.php" method="post" style="display:inline;">
                                                <input type="hidden" name="action" value="publish">
                                                <input type="hidden" name="programme_id" value="<?php echo $prog['ProgrammeID']; ?>">
                                                <button class="btn btn-outline small" type="submit">Publish</button>
                                            </form>
                                        <?php endif; ?>

                                        <!-- Delete button -->
                                        <form action="dashboard.php" method="post" style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this programme?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="programme_id" value="<?php echo $prog['ProgrammeID']; ?>">
                                            <button class="btn btn-danger small" type="submit">Delete</button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<?php include '../includes/footer.php'; ?>