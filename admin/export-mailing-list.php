<?php
// Only admins can export the mailing list
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../includes/db.php';

// Tell the browser this is a CSV file download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="mailing-list.csv"');

// Open the output stream
$output = fopen('php://output', 'w');

// Write the header row
fputcsv($output, ['Name', 'Email', 'Programme', 'Registered At']);

// Get all interested students with their programme names
$result = mysqli_query($conn,
    "SELECT i.StudentName, i.Email, p.ProgrammeName, i.RegisteredAt
     FROM InterestedStudents i
     JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
     ORDER BY p.ProgrammeName ASC, i.RegisteredAt ASC"
);

// Write each row to the CSV
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['StudentName'],
        $row['Email'],
        $row['ProgrammeName'],
        $row['RegisteredAt']
    ]);
}

fclose($output);
exit;
?>