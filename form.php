<!DOCTYPE html>
<html>
<head>
  <title>Feedback Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

	<h1>Feedback Form</h1>
	<form action="process_feedback.php" method="post">
	  <label for="name">Name (optional):</label>
	  <input type="text" id="name" name="name"><br><br>
	
	  <label for="email">Email (optional):</label>
	  <input type="email" id="email" name="email"><br><br>
	
	  <label for="comments">Comments (required):</label>
	  <textarea id="comments" name="comments" rows="4" cols="50" required></textarea><br><br>
	
	  <input type="submit" value="Submit">
	</form>

</body>
</html>

