<?php
require_once 'db/connect.php' ; 
if(!isset($_GET["id"])){
    header ("location : index.php"); 
    exit ; 
}

    $id = $_GET["id"] ;
$result = $conn->query("SELECT task_description FROM tasks WHERE id = $id");
$task = "";
if ($result && $row = $result->fetch_assoc()) {
    $task = $row['task_description'];

}
    

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["task"])){


    $task  = trim($_POST["task"])  ;
  if(!empty($task)){
        $stmt = $conn->prepare("UPDATE tasks SET task_description = ? WHERE id = ?");
        $stmt->bind_param("si", $task, $id); // "s" for string, "i" for integer
        $stmt->execute();

        $stmt->close() ; 
        $_SESSION["message"]  = "updated successfully" ; 
        header("location: index.php") ;     




}   

}

//   


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>update</title>
</head>

<body>
    <div class="container mt-5">

        <h1 class="text-center mb-4">update task</h1>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST">
                    <div class="input-group">
                            <input type="text" name="task" class="form-control" placeholder="Enter a new task" required value="<?php echo $task; ?>">

                        <button type="submit" class="btn btn-primary">update</button>
                    </div>
                </form>
        </div>

        </div>
</body> 
</div>


</html>