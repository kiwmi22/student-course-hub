<?php
include '../includes/db.php';
include '../includes/header.php';

// Get filter values from the URL if submitted
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$level   = isset($_GET['level'])   ? mysqli_real_escape_string($conn, $_GET['level'])   : '';

// Build the query dynamically based on filters
$sql = "SELECT p.ProgrammeID, p.ProgrammeName, p.Description, p.Image, l.LevelName
        FROM Programmes p
        JOIN Levels l ON p.LevelID = l.LevelID
        WHERE p.Published = 1";

if ($keyword !== '') {
    $sql .= " AND p.ProgrammeName LIKE '%$keyword%'";
}
if ($level === 'Undergraduate' || $level === 'Postgraduate') {
    $sql .= " AND l.LevelName = '$level'";
}

$result = mysqli_query($conn, $sql);
?>

<main id="main-content" class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Programme Directory</p>
            <h2>Available degree programmes</h2>
        </div>

        <!-- Search and filter form -->
        <form class="toolbar card" action="programmes.php" method="get">
            <div class="form-row two-col">
                <div class="form-group">
                    <label for="keyword">Search by keyword</label>
                    <input type="text" id="keyword" name="keyword"
                           placeholder="e.g. Cyber Security"
                           value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                <div class="form-group">
                    <label for="level">Filter by level</label>
                    <select id="level" name="level">
                        <option value="">All Levels</option>
                        <option value="Undergraduate" <?php echo $level === 'Undergraduate' ? 'selected' : ''; ?>>Undergraduate</option>
                        <option value="Postgraduate"  <?php echo $level === 'Postgraduate'  ? 'selected' : ''; ?>>Postgraduate</option>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Search Programmes</button>
        </form>

        <!-- Programme cards from database -->
        <div class="grid grid-3 programme-grid">
            <?php if (mysqli_num_rows($result) === 0): ?>
                <p>No programmes found.</p>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <article class="card programme-card">
                        <?php if (!empty($row['Image'])): ?>
                            <img
                                src="../assets/images/programmes/<?php echo htmlspecialchars($row['Image']); ?>"
                                alt="<?php echo htmlspecialchars($row['ProgrammeName']); ?>"
                                style="width: 100%; height: 160px; object-fit: cover; border-radius: 10px; margin-bottom: 1rem;"
                            >
                        <?php endif; ?>
                        <span class="tag"><?php echo htmlspecialchars($row['LevelName']); ?></span>
                        <h3><?php echo htmlspecialchars($row['ProgrammeName']); ?></h3>
                        <p><?php echo htmlspecialchars($row['Description']); ?></p>
                        <a class="btn btn-outline small"
                           href="programme-details.php?id=<?php echo $row['ProgrammeID']; ?>">
                           View Details
                        </a>
                    </article>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>