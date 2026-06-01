<?php
//form method

$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Guest!';
$color = isset($_GET['color']) ? htmlspecialchars($_GET['color']) : 'white';


// if(isset($_GET['name'])&&isset($_GET['color'])){
//     $name=htmlspecialchars($_GET['name']);
//      $color=htmlspecialchars($_GET['color']);
// }
// else{
//     $name="Guest";
//     $color="White";
// }
?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome <?php echo $name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body style="background-color:<?php echo $color ?>"class="min-h-screen flex items-center justify-center" >
    <div class="p-8 bg-white rounded-2xl max-w-md w-full shadow-xl  ">
        <div class="flex justify-center  items-center flex-col  ">
            <img src="  ../images/user.jpg"  class="w-12 h-12 rounded-full"/>
            <h1 class="text-2xl font-bold text-center mb-4">Hello,<?php echo $name; ?></h1>
            <p class="mb-4 text-gray-600">We're glad to have you here.</p>
        </div>
        <div class="flex border p-2 rounded-xl text-center justify-center items-center gap-4">
            <p class="w-6 h-6 rounded-full " style=" background-color:<?php echo $color ?>"></p>
            <p>Your favourite color is<span class="font-bold"> <?php echo $color?></span></p>
        </div>
        <p class="p-6">🖇️Look at the URL bar above --you can see your data inside it!</p>

         <a href="index.php" class="bg-blue-400 text-center w-full py-2 font-semibold rounded-lg inline-block "><-Go Back</a>
    </div>
</body>

</html>