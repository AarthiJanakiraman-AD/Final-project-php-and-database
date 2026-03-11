<?php
include("db.php");

$sql = "SELECT * FROM members";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$row["name"]."</td>"; echo "<br>";
    echo "<td>".$row["age"]."</td>";echo "<br>";
    echo "<td>".$row["food"]."</td>";echo "<br>";
    echo "<td><img src='img/".$row["photo"]."' width='80'></td>";echo "<br>";
    echo "<td>".$row["mobile"]."</td>";echo "<br>";
    echo "</tr>";echo "<br>";
    echo "<br>";
    echo "<br>";
}
?>