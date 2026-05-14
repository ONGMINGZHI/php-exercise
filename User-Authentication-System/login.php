<?php
    session_start();

    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;

    if(isset ($_POST['email'])){

    $db = new PDO("mysql:host=localhost;dbname=user-todo-exercise","root","");

    $query ="SELECT*FROM users WHERE email=:email";

    $statement =$db->prepare($query);
    $statement->execute(array(
        ':email'=>$email,
    ));
    $user = $statement->fetchAll();

    $is_password_match = password_verify($password, $user[0]['password']);
    

    if($is_password_match){
        $_SESSION['user'] = $user[0];
    header("Location: index.php");
    }else{
        echo"<h1>Wrong password!</h1>";

    }

    }
