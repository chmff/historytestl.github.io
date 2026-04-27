<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    require_once 'database/connection.php';
    $score = 0;
    if(isset($_SESSION['score'])){
       $score = $_SESSION['score'];
    }
    $scenario_id = 1;
    if(isset($_SESSION['scenario_id'])){
        $scenario_id = $_SESSION['scenario_id'];
    }
  
    $result = $conn->query("SELECT * FROM result_text WHERE scenario_id = $scenario_id AND $score >= min_score AND $score <= max_score");
    $result_text = $result->fetch(PDO::FETCH_ASSOC);
  
    if(isset($_SESSION['user'])){
        $user_id = $_SESSION['user']['userId'];
        $conn->query("INSERT INTO results(user_id, scenario_id, total_score, result_id) VALUES ($user_id, $scenario_id, $score, " . $result_text['id'] . ")");
    }
    ?>
    <h1>Результат</h1>
    <p><?= $score ?></p>
    <h2><?= $result_text['title']; ?></h2>
    <p><?= $result_text['description']; ?></p>
    <a href="php/logOut.php">Выйти</a>
    <a href="test.php?scenario_id=<?= $scenario_id ?>&step=1">Пройти заново</a>
</body>
</html>
<?php
unset($_SESSION['score']);
unset($_SESSION['answers']);
unset($_SESSION['scenario_id']);
 ?>