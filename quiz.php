<?php
session_start();
include 'db.php';
$_SESSION['username'] = $_POST['username'] ?? 'Guest';
$result = $conn->query("SELECT * FROM questions LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>
<link rel="stylesheet" href="style.css">
<style>
    .question-box { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; }
</style>
</head>
<body>
<div class="container">
<h2>Quiz</h2>
<form action="result.php" method="post">
<?php
$qno = 1;
while($row = $result->fetch_assoc()) {
?>
<div class="question-box">
    <p><strong><?php echo $qno . ". " . $row['question']; ?></strong></p>

    <?php for($i=1;$i<=4;$i++):
        $optionText = $row['option'.$i] ?? 'Option missing';
    ?>
        <label>
            <input type="radio" name="answer<?php echo $qno; ?>" value="<?php echo $i; ?>" required>
            <?php echo htmlspecialchars($optionText); ?>
        </label><br>
    <?php endfor; ?>

    <input type="hidden" name="correct<?php echo $qno; ?>" value="<?php echo $row['correct_option']; ?>">
</div>
<?php
$qno++;
}
?>
<br>
<button type="submit">Submit Quiz</button>
</form>
</div>
</body>
</html>