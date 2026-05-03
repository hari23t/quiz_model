<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enter Username</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Enter Username</h2>
    <form action="quiz.php" method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <button type="submit">Start Quiz</button>
    </form>
</div>
</body>
</html>