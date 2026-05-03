<?php
include 'db.php';
$result = $conn->query("SELECT * FROM results ORDER BY taken_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Quiz History</h2>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>Username</th>
        <th>Score</th>
        <th>Correct</th>
        <th>Wrong</th>
        <th>Grade</th>
        <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo $row['score']; ?></td>
        <td><?php echo $row['correct']; ?></td>
        <td><?php echo $row['wrong']; ?></td>
        <td><?php echo $row['grade']; ?></td>
        <td><?php echo $row['taken_at']; ?></td>
    </tr>
    <?php } ?>
</table>
</div>
</body>
</html>