<?php 
session_start();
if(!isset($_SESSION['name'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard Page</h1>
    <h2>Welcome back, <?php echo $_SESSION['name'] ;?> </h2>
    <a href="addrecord.php">Add Record</a>
    <br>
    <h3>The list of Employees</h3><br>
    <?php 
    include("database.php");
    $result=$collection->find();
    echo "<table border='2' cellpadding='5'> 
    <tr>
    <th>Name</th><th>Email</th><th>Salary</th><th>Location</th><th>Edit</th><th>Delete</th>
    </tr>";
    foreach($result as $res){
        echo "
        <tr>
        <td>{$res['name']}</td>
        <td>{$res['email']}</td>
        <td>{$res['salary']}</td>
        <td>{$res['location']}</td>
        <td><a href='edit.php?id={$res['_id']}'>Edit</a></td>
        <td><a href='delete.php?id={$res['_id']}'
            onclick =\"return confirm('Are you sure do you want to delete');\">Delete </a></td>
        </tr>";
    }
    echo "</table>";

    
    ?>
    
    

    
</body>
</html>