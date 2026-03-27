<?php
include '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action      = $_POST['action']       ?? '';
    $module_id   = (int)($_POST['module_id']   ?? 0);
    $module_name = htmlspecialchars(trim($_POST['module_name']        ?? ''));
    $module_desc = htmlspecialchars(trim($_POST['module_description'] ?? ''));
    $leader_id   = (int)($_POST['module_leader'] ?? 0);

    // --- ADD a new module ---
    if ($action === 'add') {

        if ($module_name === '') {
            $errors[] = 'Module name is required.';
        }
        if ($leader_id === 0) {
            $errors[] = 'Please select a module leader.';
        }

        if (empty($errors)) {
            $safe_name = mysqli_real_escape_string($conn, $module_name);
            $safe_desc = mysqli_real_escape_string($conn, $module_desc);

            mysqli_query($conn,
                "INSERT INTO Modules (ModuleName, ModuleLeaderID, Description)
                 VALUES ('$safe_name', $leader_id, '$safe_desc')"
            );
            $success = 'Module added successfully.';
        }

    // --- DELETE a module ---
    } elseif ($action === 'delete' && $module_id > 0) {

        mysqli_query($conn, "DELETE FROM Modules WHERE ModuleID = $module_id");
        $success = 'Module deleted.';

    // --- UPDATE module leader ---
    } elseif ($action === 'update_leader' && $module_id > 0) {

        if ($leader_id === 0) {
            $errors[] = 'Please select a module leader.';
        } else {
            mysqli_query($conn,
                "UPDATE Modules SET ModuleLeaderID = $leader_id
                 WHERE ModuleID = $module_id"
            );
            $success = 'Module leader updated.';
        }
    }
}

// Load all modules with their current leader
$modules_result = mysqli_query($conn,
    "SELECT m.ModuleID, m.ModuleName, m.Description, s.Name AS LeaderName
     FROM Modules m
     JOIN Staff s ON m.ModuleLeaderID = s.StaffID
     ORDER BY m.ModuleName ASC"
);

// Load all staff for dropdowns
$staff_result = mysqli_query($conn, "SELECT StaffID, Name FROM Staff ORDER BY Name ASC");
$staff_list   = [];
while ($s = mysqli_fetch_assoc($staff_result)) {
    $staff_list[] = $s;
}
?>

<main id="main-content" class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Admin Area</p>
            <h2>Manage Modules</h2>
            <p><a href="dashboard.php">← Back to dashboard</a></p>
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

        <!-- Add new module form -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3>Add New Module</h3>
            <form action="manage-modules.php" method="post">
                <input type="hidden" name="action" value="add">

                <div class="form-row two-col">
                    <div class="form-group">
                        <label for="module_name">Module name</label>
                        <input type="text" id="module_name" name="module_name" placeholder="Enter module name">
                    </div>
                    <div class="form-group">
                        <label for="module_leader">Module leader</label>
                        <select id="module_leader" name="module_leader">
                            <option value="0">-- Select a leader --</option>
                            <?php foreach ($staff_list as $staff): ?>
                                <option value="<?php echo $staff['StaffID']; ?>">
                                    <?php echo htmlspecialchars($staff['Name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="module_description">Description</label>
                    <textarea id="module_description" name="module_description" rows="3" placeholder="Enter module description"></textarea>
                </div>

                <button class="btn btn-primary" type="submit">Add Module</button>
            </form>
        </div>

        <!-- All modules table -->
        <div class="card">
            <h3>All Modules</h3>
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Description</th>
                            <th>Current Leader</th>
                            <th>Assign New Leader</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($mod = mysqli_fetch_assoc($modules_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mod['ModuleName']); ?></td>
                                <td><?php echo htmlspecialchars($mod['Description']); ?></td>
                                <td><?php echo htmlspecialchars($mod['LeaderName']); ?></td>
                                <td>
                                    <!-- Assign a new leader to this module -->
                                    <form action="manage-modules.php" method="post" style="display:flex; gap: 0.5rem;">
                                        <input type="hidden" name="action" value="update_leader">
                                        <input type="hidden" name="module_id" value="<?php echo $mod['ModuleID']; ?>">
                                        <select name="module_leader" style="padding: 0.4rem; border: 1px solid var(--border); border-radius: 8px; font: inherit;">
                                            <option value="0">-- Select --</option>
                                            <?php foreach ($staff_list as $staff): ?>
                                                <option value="<?php echo $staff['StaffID']; ?>">
                                                    <?php echo htmlspecialchars($staff['Name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline small" type="submit">Assign</button>
                                    </form>
                                </td>
                                <td>
                                    <!-- Delete module -->
                                    <form action="manage-modules.php" method="post" style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this module?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="module_id" value="<?php echo $mod['ModuleID']; ?>">
                                        <button class="btn btn-danger small" type="submit">Delete</button>
                                    </form>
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