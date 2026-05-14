<?php

$totalCorrectQuestions = 0;
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $q1 = isset($_POST['q1']) ? $_POST['q1'] : null;
    $q2 = isset($_POST['q2']) ? $_POST['q2'] : null;

    if($q1 == "Paris"){
        $totalCorrectQuestions += 1;
    }
    if($q2 == "4"){
        $totalCorrectQuestions += 1;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
</head>
<body>
    <h1>Quiz Results</h1>
    <h3>Correct answers: <?= $totalCorrectQuestions ?> out of 2.</h3>

    <h2>1. What is the capital of France?</h2>
    <h3>Your answer: <?= $q1 ?></h3>
    <h3>Correct answer: Paris</h3>

    <h2>1. What is 2 + 2</h2>
    <h3>Your answer: <?= $q2 ?></h3>
    <h3>Correct answer: 4</h3>
</body>
</html>