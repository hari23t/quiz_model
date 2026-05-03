<?php
session_start();
include 'db.php';
$correct = 0;
$wrong = 0;
for($i=1; $i<=10; $i++){
    $answer = $_POST["answer$i"] ?? '';
    $correctAnswer = $_POST["correct$i"] ?? '';
    if($answer == $correctAnswer){
        $correct++;
    } else {
        $wrong++;
    }
}
$score = $correct * 10;
if($score >= 80){
    $grade = "Gold";
} elseif($score >= 50){
    $grade = "Silver";
} else {
    $grade = "Bronze";
}
$username = $_SESSION['username'] ?? 'Guest';
$stmt = $conn->prepare("INSERT INTO results (username, score, correct, wrong, grade) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("siiis", $username, $score, $correct, $wrong, $grade);
$stmt->execute();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Result</h2>
<p><strong>Name:</strong> <?php echo $_SESSION['username'] ?? 'Guest'; ?></p>
<p><strong>Correct:</strong> <?php echo $correct; ?></p>
<p><strong>Wrong:</strong> <?php echo $wrong; ?></p>
<p><strong>Score:</strong> <?php echo $score; ?></p>
<p><strong>Grade:</strong> <?php echo $grade; ?></p>
<h3>Question Feedback:</h3>
<ol>
<?php
for($i=1;$i<=10;$i++){
    $answer = $_POST["answer$i"] ?? '';
    $correctAnswer = $_POST["correct$i"] ?? '';
    $status = ($answer == $correctAnswer) ? 'Correct' : 'Wrong';
    echo "<li>Question $i: $status (Your answer: $answer, Correct: $correctAnswer)</li>";
}
?>
</ol>
<br><br>
<form action="history.php" method="get">
    <button type="submit">View All Results</button>
</form>
</div>
</body>
</html>