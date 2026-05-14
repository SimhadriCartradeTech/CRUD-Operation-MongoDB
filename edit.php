
<?php

include("database.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
}else{
    header("Location: dashboard.php");
    exit();
}
$result = $collection->findOne([
    "_id" => new MongoDB\BSON\ObjectId($id)
]);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Page</title>
    
</head>
<body>
    <form method="post" action="">
        <h1>Edit Page</h1>
        Name : 
        <input type="text" name="name" id="name" value="<?php echo $result['name']?>"><br><br>
        Email : 
        <input type="text" name="email" id="email" value="<?php echo $result['email']?>"><br><br>
        Salary : 
        <input type="text" name="salary" id="salary" value="<?php echo $result['salary']?>"><br><br>
        Location : 
        <input type="text" name="location" id="location" value="<?php echo $result['location']?>"><br><br>

        <input type="submit" name="update" value="Update">
    </form>

    <?php
    
    if(isset($_POST['update'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $salary=$_POST['salary'];
        $location=$_POST['location'];

        $collection->updateOne(["_id"=>new MongoDB\BSON\ObjectId($id)],['$set'=>[
                                                        "name"=>$name,
                                                        "email"=>$email,
                                                        "salary"=>$salary,
                                                        "location"=>$location
                                                    ]
                                            ]
                            );
        echo "<script>
        alert('Update Successfull !');
        window.location='dashboard.php';
        </script>";

    }
    
    
    ?>
    
</body>
</html>