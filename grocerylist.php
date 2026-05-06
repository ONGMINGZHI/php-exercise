<?php 

$db = new PDO("mysql:host=localhost;dbname=grocery","root","");
    // the second root is only for Mac users
    // If using Windows,leave the string empty

    if(isset($_POST['name']) && isset($_POST['quantity'])){
        $name = $_POST['name'];
        $quantity = $_POST['quantity'];
        $query ="INSERT INTO shopping_list (name,quantity) VALUES(:name,:quantity)";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':name'=>$name,
                 ':quantity'=>$quantity
    ));
    } 

    if(isset($_POST['id']) && isset($_POST['checked'])){
        $id = $_POST['id'];
        $checked = $_POST['checked'];
        $query ="UPDATE shopping_list SET checked=:checked WHERE id=:id";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':id'=>$id,
                 ':checked'=>$checked
    ));
    }

      if(isset($_POST['delete'])){
        $id = $_POST['delete'];
        $query ="DELETE FROM shopping_list WHERE id=:id";
        $stmt =$db->prepare($query);
        $stmt->execute(array(
                 ':id'=>$id,
    ));
    }
  
  

    $query ="SELECT*FROM shopping_list";

    $statement =$db->prepare($query);
    $statement->execute([]);
    $shopping_list = $statement->fetchAll();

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
    <title>Grocery Shopping List</title>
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
        <h3 class="card-title mb-3">My Grocery Shopping List</h3>
        <ul class="list-group">
         
            <?php foreach($shopping_list as $item):?>
            <li
            class="list-group-item d-flex justify-content-between align-items-center"
          >
            <div>
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                <input type="hidden" name="checked" value="<?= !$item['checked'] ?>">
                <button class="btn btn-sm btn-<?= $item['checked'] ? 'success' : 'light'; ?>">
                    <i class="bi bi-<?= $item['checked'] ? 'check-square' : 'square'; ?>"></i>
              </button>
             </form>
              
              <span class="ms-2 <?= $item['checked'] ? 'text-decoration-line-through':''; ?>"><?= $item['name'] ?> (<?= $item['quantity'] ?>)</span>
            </div>
            <div>
              <form method="post">
                <input type="hidden" name="delete" value="<?= $item['id']?>">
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
              name="name"
              placeholder="Add new item..."
              required
            />
            <input
              type="number"
              class="form-control"
              name="quantity"
              placeholder="Quantity"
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