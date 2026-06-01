<?php
//Form method
if($_SERVER['REQUEST_METHOD']=="POST"){
    $submitEmail=$_POST['user_email'];
    $submitPassword=$_POST['user-password'];

    $correctEmail= "admin@gmail.com";
    $correctPassword="admin";

    if($submitEmail==$correctEmail && $submitPassword== $correctPassword){
        $message= "welcome to Admin";
        $bgColor="bg-green-100 text-green-700";
    }else{
         $message= "Invalid Emailor Password!";
        $bgColor="bg-red-100 text-red-700";
    }
} else{
    echo "You can't access this page directly!";
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process</title>
      <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex justify-center items-center">
    <div class="w-1/3 p-8 rounded-lg shadow-lg bg-white flex flex-col gap-5 ">
        <div class="<?php echo $bgColor;?> gap-5  rounded-lg shadow-xl p-4">
            <h2 class="font-bold text-2xl"><?php echo $message; ?></h2>
            <p class="text-md">You Entered:<?php echo $submitEmail; ?></p>
         </div>
            <a href="login.php" class="bg-blue-400 text-center px-8 py-1 font-semibold rounded-lg  ">Back to Login</a>
        
    
    </div>
    
</body>
</html>