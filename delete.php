<?php
include("database.php");
if(isset($_GET['id'])){
    $id=new MongoDB\BSON\ObjectId($_GET['id']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Page</title>
</head>
<body>
    <?php
    $collection->deleteOne(["_id"=>$id]);
    
    echo "<script>
        alert('Deleted Successfully !');
        window.location='dashboard.php';
        </script>";
    ?>
    
</body>
</html>