<?php
$length=$width=$area=0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Example 2.4</title>
</head>
<body>
    <form method="POST" action="">
    <h2>PHP Example 2.4</h2>

<?php 
if(isset($_POST["compute"])){
    $length=$_POST["length"];
    $width=$_POST["width"];
    $area=$length*$width;
}
?>
    <p>Length: <input type="text" name="length" value="<?=$length;?>"/></p>
           <p>Width: <input type="text" name="width" value="<?=$width;?>"/></p>
           <input type="submit" name="compute" value="Compute"/>
           <p>Area: <input type="text" name="area" value="<?=$area;?>"/></p>
           </form>

</body>
</html>