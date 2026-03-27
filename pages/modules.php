<?php
include '../includes/db.php';
include '../includes/header.php';

// Get all modules with their leader and count how many programmes share them
$sql = "SELECT m.ModuleName, s.Name AS LeaderName, m.Description,
        COUNT(pm.ProgrammeID) AS ProgrammeCount
        FROM Modules m
        JOIN Staff s ON m.ModuleLeaderID = s.StaffID
        LEFT JOIN ProgrammeModules pm ON m.ModuleID = pm.ModuleID
        GROUP BY m.ModuleID, m.ModuleName, s.Name, m.Description
        ORDER BY m.ModuleName ASC";

$result = mysqli_query($conn, $sql);
?>

<main id="main-content" class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Modules</p>
            <h2>All modules</h2>
            <p>Modules marked as shared appear across more than one programme.</p>
        </div>

        <div class="table-card card">
            <table>
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Leader</th>
                        <th>Description</th>
                        <th>Shared?</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['ModuleName']); ?></td>
                            <td><?php echo htmlspecialchars($row['LeaderName']); ?></td>
                            <td><?php echo htmlspecialchars($row['Description']); ?></td>
                            <td>
                                <?php if ($row['ProgrammeCount'] > 1): ?>
                                    <span style="color: #1a7f37; font-weight: 700;">
                                        Yes (<?php echo $row['ProgrammeCount']; ?> programmes)
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-soft);">No</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>