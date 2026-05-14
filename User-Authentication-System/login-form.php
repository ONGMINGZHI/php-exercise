<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title> <label for="Login Form"></label>t</title>
</head>
<body>
    <form action="./login.php" method="post" class="">
        <div
      class="card rounded shadow-sm"
      style="max-width: 500px; margin: 60px auto;"
    >
      <div class="card-body">
                <h2 class="text-center text-secondary">Login To Your  Account</h2>
<hr>
        <div class="form-group">
            <label for ="email">Email address </label>
            <input type="email" class ="form-control" id = "email" name ="email" required>
        </div>
        
        <div class = "form-group">
            <label for="password">Password:</label>
            <input type ="password" class="form-control" id="password" name="password" required>
                    <br/>
                    <input type="submit" value="Login"class="btn btn-primary w-100">
        </div>
        </div>
        </div>
        <h2 class="text-center"><a href="./index.php"><i class="bi bi-arrow-left-circle"></i> Go back</a></h2>

</body>
</html>
