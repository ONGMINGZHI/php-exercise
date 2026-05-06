<?php 

$db = new PDO("mysql:host=localhost;dbname=todolist","root","");
    // the second root is only for Mac users
    // If using Windows,leave the string empty

// USE $_POST ['label'] to check if it is a form submission
    if(isset($_POST['label'])){
        $label = $_POST['label'];
        $query ="INSERT INTO tasks (label) VALUES(:label)";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':label'=>$label
    ));
    } 

    // USE $_POST['id'] and $_POST['completed'] to check if it's submitting completed updates.
    if(isset($_POST['id']) && isset($_POST['completed'])){
        $id = $_POST['id'];
        $completed = $_POST['completed'];
        $query ="UPDATE tasks SET completed=:completed WHERE id=:id";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':id'=>$id,
                 ':completed'=>$completed
    ));
    }

      if(isset($_POST['delete'])){
        $id = $_POST['delete'];
        $query ="DELETE FROM tasks WHERE id=:id";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':id'=>$id,
    ));
    }
  
  

    $query ="SELECT*FROM tasks";

    $statement =$db->prepare($query);
    $statement->execute([]);
    $tasks = $statement->fetchAll();

    // ONLY USE THIS TO CHECK IF IT WORKS
    
    // if($result){
    //     foreach($result as $row){
    //         print_r($row);
    //         echo"<br/>";
    //     }
    // }


    
    ?>

<!DOCTYPE html>
<html>
  <head>
    <title>TODO App</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css"
    />
    <style type="text/css">
      body {
        background: #f1f1f1;
      }
    </style>
  </head>
  <body>
    <div
      class="card rounded shadow-sm"
      style="max-width: 500px; margin: 60px auto;"
    >
      <div class="card-body">
        <h3 class="card-title mb-3">My Todo List</h3>
        <ul class="list-group">
         
            <?php foreach($tasks as$task):?>
            <li
            class="list-group-item d-flex justify-content-between align-items-center"
          >
            <div>
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <input type="hidden" name="completed" value="<?= !$task['completed'] ?>">
                <button class="btn btn-sm btn-<?= $task['completed'] ? 'success' : 'light'; ?>">
                    <i class="bi bi-<?= $task['completed'] ? 'check-square' : 'square'; ?>"></i>
              </button>
             </form>
              
              <span class="ms-2 <?= $task['completed'] ? 'text-decoration-line-through':''; ?>"><?= $task['label'] ?></span>
            </div>
            <div>
              <form method="post">
                <input type="hidden" name="delete" value="<?= $task['id']?>">
                <button class="btn btn-sm btn-danger">
                  <i class="bi bi-trash"></i>
                </button>
            </form>
            </div>
          </li>
            <?php endforeach;?>
        </ul>
        <div class="mt-4">
          <form class="d-flex justify-content-between align-items-center" method='POST'>
            <input
              type="text"
              class="form-control"
              name="label"
              placeholder="Add new item..."
              required
            />
            <button class="btn btn-primary btn-sm rounded ms-2">Add</button>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>