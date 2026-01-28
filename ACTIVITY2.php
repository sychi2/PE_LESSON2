<?php
$num1=0;
$num2=0;
$sum=0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Example 2.3</title>
</head>
<body>
    <form method="POST" action="">
        <h2>PHP Example 2.3</h2>
         
        <?php 
        if (isset($_POST['sum'])){
            $num1=$_POST['num1'];
            $num2=$_POST['num2'];
            $sum=$num1+$num2;
        }
        ?>
           <p>Num 1: <input type="text" name="num1" value="<?=$num1;?>"/></p>
           <p>Num 2: <input type="text" name="num2" value="<?=$num2;?>"/></p>
           <input type="submit" name="add" value="add"/>
           <p>Sum: <input type="text" name="sum" value="<?=$sum;?>"/></p>
           </form>
           
</body>
</html>