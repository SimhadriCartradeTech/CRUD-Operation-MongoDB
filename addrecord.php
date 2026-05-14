<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Record</title>
</head>
<body>
    <form method="post" action="">
        <h1>Add Record</h1>
        <a href="dashboard.php">Dashboard</a><br><br>
        Name : 
        <input type="text" name="name" id="name" ><br><br>
        Email : 
        <input type="text" name="email" id="email"><br><br>
        Salary : 
        <input type="text" name="salary" id="salary"><br><br>
        Location : 
        <input type="text" name="location" id="location"><br><br>

        <input type="submit" name="submit" value="submit">
    </form>

    <?php 
    
    include("database.php");
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $salary=$_POST['salary'];
        $location=$_POST['location'];
        $collection->insertOne([ "name"=>$name,
                                "email"=>$email,
                                "salary"=>$salary,
                                "location"=>$location]);
        echo "<script>
        alert('Added Successfull !');
        </script>";
    }


    ?>
    
</body>
</html>