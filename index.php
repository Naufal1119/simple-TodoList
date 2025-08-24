<?php
// --- For development only: display all errors ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ------------------------------------------------

$conn = new mysqli("localhost", "root", "", "todolist");
if($conn->connect_error){
    die("conection failed". $conn->connect_error);
}
if(isset($_POST["addTask"])){
    $task = $_POST["task"];
    $conn->query("INSERT INTO task (task) VALUES ('$task')");
    header("Location: index.php");
}

if(isset($_GET["delete"])){
    $id = $_GET["delete"];
    $conn->query("DELETE FROM task WHERE id = '$id' ");
    header("Location: index.php");
}
if(isset($_GET["complete"])){
    $id = $_GET["complete"];
    $conn->query("UPDATE task SET status = 'completed' WHERE id = '$id' ");
    header("Location: index.php");
}
$result = $conn->query("SELECT * FROM task ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Todo List</h1>
        <form action="index.php" method="post">
        <input type="text" name="task" placeholder="Enter a task" id="">
        <button type="submit" name="addTask">Add task</button>
    </form>
    <ul>
        <?php while($row = $result->fetch_assoc()): ?>
        <li class="<?php echo $row["status"];?>">
            <strong><?php echo $row["task"]; ?></strong>
            <div class="action">
                <a href="index.php?complete=<?php echo $row["id"];?>">Complete</a>
                <a href="index.php?delete=<?php echo $row["id"];?>">Delete</a>
            </div>
        </li>
        <?php endwhile;?>
    </ul>
    </div>
</body>
</html>