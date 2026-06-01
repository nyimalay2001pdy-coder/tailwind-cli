<?php
// This is PHP code
echo "Hello from PHP!";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello,World!</h1>
   <?php
// This is PHP code
echo "Hello from PHP body!";
$name="Hla Htoo";
$age=23;
$value=33.4;
$array=[1,3,4,5];


var_dump($name);
var_dump($age);
var_dump($value);

//array
var_dump($array);

echo "Name".$name."Age".$age;


//for loop-when you know how many times
for($i=1;$i<=5;$i++){
    echo "Count: $i";
}
echo "<br>";

//while loop-runs while contition is true
$n=1;
while($n<=3)
    {
    echo "while: $n<br>";
$n++;}
echo "<br>";


//do-while-runs at least once
$x=10;
do{
    echo "Do: $x";
    $x++;
}while($x<=12);
echo "<br>";

//foreach-perfect for arrays
$fruits=["Apple","Banana", "Cherry"];
foreach($fruits as  $fruit){
    echo " $fruit";
}
echo "<br>";

//foreach with key=>value
$fruits=["Apple","Banana", "Cherry"];
foreach($fruits as $index=> $fruit){
    echo $index+1 .":". $fruit;
}
echo "<br>";

?> 
</body>
</html>
