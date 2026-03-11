<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
</head>

<body>
    <form method="POST" action="insert.php" enctype="multipart/form-data">
        <h2>Event Registration</h2><br><br> 
        Name: <input type="text" name="name" placeholder="Enter your name"><br> 
        Age: <input type="number" name="age" placeholder="Enter your age"><br> 
        Food preference: <br> <input type="radio" name="food" value="Veg">Veg
        <br><br>
        <input type="radio" name="food" value="Non-Veg">Non-Veg<br><br>
         Photo: <input type="file" name="photo">
       <br><br> 
       Phone Number: <input type="number" name="mobile" placeholder="Enter mobile Number">

        <button>submit</button><br><br><br>

    </form>
    
    <br>
    <a href="display.php"> view registerd user</a>
     <div id="output"></div>
   

</body>

</html>