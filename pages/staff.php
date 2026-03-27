<?php
include '../includes/db.php';
include '../includes/header.php';

$sql = "SELECT s.StaffID, s.Name,
        GROUP_CONCAT(DISTINCT p.ProgrammeName ORDER BY p.ProgrammeName SEPARATOR ', ') AS ProgrammesLed,
        GROUP_CONCAT(DISTINCT m.ModuleName    ORDER BY m.ModuleName    SEPARATOR ', ') AS ModulesLed
        FROM Staff s
        LEFT JOIN Programmes p ON p.ProgrammeLeaderID = s.StaffID
        LEFT JOIN Modules m    ON m.ModuleLeaderID    = s.StaffID
        GROUP BY s.StaffID, s.Name
        ORDER BY s.Name ASC";

$result = mysqli_query($conn, $sql);
?>

<main id="main-content" class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Teaching Team</p>
            <h2>Meet the staff</h2>
        </div>

        <div class="grid grid-3">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    // Generate initials for the avatar
                    $parts    = explode(' ', $row['Name']);
                    $initials = '';
                    foreach ($parts as $part) {
                        if (isset($part[0]) && ctype_alpha($part[0])) $initials .= $part[0];
                    }
                    $initials = substr($initials, 0, 2);
                ?>
                <article class="card profile-card">
                    <div class="avatar"><?php echo htmlspecialchars($initials); ?></div>
                    <h3><?php echo htmlspecialchars($row['Name']); ?></h3>
                    <?php if ($row['ProgrammesLed']): ?>
                        <p class="muted">Programme Leader</p>
                        <p><?php echo htmlspecialchars($row['ProgrammesLed']); ?></p>
                    <?php endif; ?>
                    <?php if ($row['ModulesLed']): ?>
                        <p class="muted">Module Leader</p>
                        <p><?php echo htmlspecialchars($row['ModulesLed']); ?></p>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>