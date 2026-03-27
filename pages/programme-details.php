<?php
include '../includes/db.php';
include '../includes/header.php';

// Get the programme ID from the URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    echo '<p style="padding:2rem">No programme selected. <a href="programmes.php">Go back</a></p>';
    include '../includes/footer.php';
    exit;
}

// Get programme details + level + leader name
$sql = "SELECT p.ProgrammeName, p.Description, p.Image, l.LevelName, s.Name AS LeaderName
        FROM Programmes p
        JOIN Levels l ON p.LevelID = l.LevelID
        JOIN Staff s  ON p.ProgrammeLeaderID = s.StaffID
        WHERE p.ProgrammeID = $id";

$result    = mysqli_query($conn, $sql);
$programme = mysqli_fetch_assoc($result);

if (!$programme) {
    echo '<p style="padding:2rem">Programme not found. <a href="programmes.php">Go back</a></p>';
    include '../includes/footer.php';
    exit;
}

// Get modules grouped by year with shared count
$moduleSQL = "SELECT m.ModuleName, m.Description, pm.Year, s.Name AS ModuleLeader,
              COUNT(pm2.ProgrammeID) AS IsShared
              FROM ProgrammeModules pm
              JOIN Modules m ON pm.ModuleID = m.ModuleID
              JOIN Staff s ON m.ModuleLeaderID = s.StaffID
              LEFT JOIN ProgrammeModules pm2 ON m.ModuleID = pm2.ModuleID
              WHERE pm.ProgrammeID = $id
              GROUP BY m.ModuleID, m.ModuleName, m.Description, pm.Year, s.Name
              ORDER BY pm.Year ASC";

$moduleResult = mysqli_query($conn, $moduleSQL);

// Group modules by year
$modulesByYear = [];
while ($mod = mysqli_fetch_assoc($moduleResult)) {
    $modulesByYear[$mod['Year']][] = $mod;
}
?>

<main id="main-content" class="section">
    <div class="container programme-layout">
        <section>
            <?php if (!empty($programme['Image'])): ?>
                <img
                    src="../assets/images/programmes/<?php echo htmlspecialchars($programme['Image']); ?>"
                    alt="<?php echo htmlspecialchars($programme['ProgrammeName']); ?>"
                    style="width: 100%; height: 220px; object-fit: cover; border-radius: 14px; margin-bottom: 1.5rem;"
                >
            <?php endif; ?>

            <span class="tag"><?php echo htmlspecialchars($programme['LevelName']); ?></span>
            <h2><?php echo htmlspecialchars($programme['ProgrammeName']); ?></h2>
            <p class="lead"><?php echo htmlspecialchars($programme['Description']); ?></p>

            <div class="card">
                <h3>Programme Leader</h3>
                <p><?php echo htmlspecialchars($programme['LeaderName']); ?></p>
            </div>
        </section>

        <aside class="card sidebar-card">
            <h3>Quick Actions</h3>
            <ul class="side-list">
                <li><a href="interest-form.php?id=<?php echo $id; ?>">Register interest</a></li>
                <li><a href="staff.php">View staff</a></li>
                <li><a href="programmes.php">All programmes</a></li>
            </ul>
        </aside>
    </div>

    <!-- Modules by Year -->
    <section class="section section-muted">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Modules by Year</p>
                <h2>Course structure</h2>
            </div>

            <div class="grid grid-3">
                <?php foreach ($modulesByYear as $year => $modules): ?>
                    <div class="card">
                        <h3>Year <?php echo $year; ?></h3>
                        <ul class="simple-list">
                            <?php foreach ($modules as $mod): ?>
                                <li>
                                    <?php echo htmlspecialchars($mod['ModuleName']); ?>
                                    <?php if ($mod['IsShared'] > 1): ?>
                                        <span style="font-size: 0.8rem; color: var(--primary-dark); font-weight: 700;"> — Shared</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>