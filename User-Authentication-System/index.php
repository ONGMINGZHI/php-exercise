
<?php 

session_start();
if(!isset($_SESSION['user'])):

?>
<?php require ('home.php');
?>
<?php else: ?>
<?php require ('todolist.php'); ?>
<?php endif; ?>