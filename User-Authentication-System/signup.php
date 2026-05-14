<?php

    $name = isset($_POST['name']) ? $_POST['name'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    $comfirm_password = isset($_POST['comfirm_password']) ? $_POST['comfirm_password'] : null;

        $db = new PDO("mysql:host=localhost;dbname=user-todo-exercise","root","");

    if($name !=null && $email !=null && $password !=null && $comfirm_password !=null){
        if($password == $comfirm_password){
            $query ="INSERT INTO users (name,email,password) VALUES(:name,:email,:password)";

    $statement =$db->prepare($query);
    $statement->execute(array(
        ':name'=>$name,
        ':email'=>$email,
        ':password'=>$password = password_hash($password,PASSWORD_BCRYPT),
    ));
    header("Location: index.php");
        }else{
            echo"<h1>Password does not match with Comfirm Password!</h1>";
        }
        
    }

?>
