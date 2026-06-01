<?php
$users = [
    [
        "name" => "Alex Walker",
        "role" => "Administrator",
        "status" => "Active",
        "avatar" => "AW"
    ],

    [
        "name" => "Sarah Smith",
        "role" => "Editor",
        "status" => "Active",
        "avatar" => "SS"
    ],

    [
        "name" => "Mike Johnson",
        "role" => "Subscriber",
        "status" => "Inactive",
        "avatar" => "MJ"
    ],

    [
        "name" => "Alice",
        "role" => "Manager",
        "status" => "Active",
        "avatar" => "AE"
    ],

    [
        "name" => "Amera",
        "role" => "Content Creater",
        "status" => "Inactive",
        "avatar" => "AA"
    ],

    [
        "name" => "Mine",
        "role" => "Owner",
        "status" => "Active",
        "avatar" => "ME"
    ],

    [
        "name" => "Kaung",
        "role" => "Director",
        "status" => "Active",
        "avatar" => "KG"
    ],

    [
        "name" => "Min Ngwe",
        "role" => "Content Writer",
        "status" => "Active",
        "avatar" => "MN"
    ],

    [
        "name" => "NayYat Kaung",
        "role" => "User",
        "status" => "Inactive",
        "avatar" => "NK"
    ],

];
 $showOnlyActive=false;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body  class=" flex justify-center   min-h-screen">
    <d iv class="bg-blue-200  p-7 rounded-3xl shadow-lg  w-1/2 my-6"> 
     <header class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-3xl font-semibold">User Directory</h1>
            <p class="text-gray-600">Generated dynamically using a PHP foreach loop</p>
        </div>
        <div class="text-gray-600">
            Total Users:<?php echo count($users)?>
        </div>
        
     </header>

     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">

     <?php
     foreach($users as $user){
        if($showOnlyActive==true && $user['status'] =='Inactive')
            {
                continue;//skip
            }
        if($user['status']=='Active'){
            $cardOpacity= "opacity-100 bg-white";
            $badgeColor= "bg-green-100 text-green-800 ";
        }
        else{
            $cardOpacity="opacity-50 bg-red-200";
            $badgeColor= "bg-gray-200 text-red-800";
        }
     
     ?>
        <div class=" rounded-2xl shadow-md p-4 gap-4 flex <?php echo $cardOpacity?>" >
            <div class="bg-blue-500 w-10 h-10 font-bold flex justify-center items-center text-white rounded-full ">
                <?php echo $user['avatar'];
                ?>
            </div>
            <div class="">
                <h2 calss="font-bold text-xl"><?php echo $user['name'];?></h2>
                <p class="text-gray-800 text-md"><?php echo $user['role'];
                ?></p>
                <span class=" <?php echo $badgeColor?>font-semibold rounded-lg px-2"><?php echo $user['status'];
                ?></span>
            </div>
        </div>
        <?php
        }
        ?>
     </div>
    </d>
    
</body>
</html>