<?php
include("db.php");

$name = $_POST["name"];
$age = $_POST["age"];
$food = $_POST["food"];


$photo = $_FILES["photo"]["name"];
$local=$_FILES["photo"]["tmp_name"];
$destination="img/";
if(move_uploaded_file($local,$destination.$photo))
    {
echo "<script>alert('Register successfully')</script>";
 
    }

$mobile = $_POST["mobile"];

$sql = "INSERT INTO members(name,age,food,photo,mobile)
        VALUES ('$name','$age','$food','$photo','$mobile')";

mysqli_query($conn,$sql);



if($conn-> query($sql) )
    {
        echo "register successfull <br><br>";
        echo "<a href='display.php'>View Data </a>";

        
    }   
    else{
        echo "error";
    } 

    ?>