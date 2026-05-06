<?php


    $name =isset($_POST ['name'])?$_POST['name']:null;
    $email =isset($_POST ['email'])?$_POST['email']:null;
    $comments =isset($_POST ['comments'])?$_POST['comments']:null;

    
	echo 'Thank you for your feedback!Here is the submitted data:';
    echo "<br/>";
	echo'Name:'. $name;
    echo "<br/>";
    echo 'Email:'.$email;
    echo "<br/>";
    echo 'Comments:'.$comments;
?>