<?php 
require_once 'db/connect.php' ; 
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])){
    $task  = trim($_POST["task"])  ;
    print_r($task) ; 
    if(!empty($task)){
        $stmt = $conn->prepare("insert into tasks (task_description)  values ( ? )")  ; 
        $stmt->bind_param("s" , $task) ; 
        $stmt->execute() ; 

        $stmt->close() ; 
        header("location:index.php") ;
        exit ;  

    }        
}


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>todo list app</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container mt-5">

        <?php if (isset($_SESSION['message']) ) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php  endif  ?>
        <h1 class="text-center mb-4">To-Do List</h1>
        


        <div class="card mb-4">
            <div class="card-body">
                <form action="index.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="task" class="form-control" placeholder="Enter a new task" required>
                        <button type="submit" class="btn btn-primary">Add Task</button>
                    </div>
                </form>
            </div>
        </div>

        <ul class="list-group">
            <?php  
    $sql="select * from tasks"  ;  
     $res = mysqli_query($conn , $sql ) ;      
    ?>



            <?php if (mysqli_num_rows($res) > 0) : ?>
            <?php while ($task = mysqli_fetch_assoc($res)) : ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <h5><?php echo $task["id"]; ?></h2>
                    <h5><?php echo $task["task_description"]; ?></h2>
                        <div>
                            <button class="btn btn-warning"> <a href="update.php?id=<?php echo $task['id']; ?>">update
                                </a> </button>
                            <button class="btn btn-danger">
                                <a href="delete.php?id=<?php echo $task['id']; ?>"
                                    onclick='return confirm("Are you sure?")'>Delete</a>
                            </button>




                        </div>
            </li>
            <?php endwhile; ?>
            <?php endif; ?>




        </ul>

    </div>

</body>

</html>