


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-200">
    
         <nav class="w-full bg-gray-900 flex justify-between pt-4 ">
        <div class="flex gap-4 p-2 ">
            <p class="bg-purple-600 w-10 h-10 rounded-xl"></p>
            <p class="text-gray-500">My App</p>
        </div>
        <div class="flex justify-end px-12 gap-4 ">
            <p class="text-gray-500">Logged in as Aung
                <button class="rounded-xl w-34 bg-red-800/50 border-red-500 py-1 px-3 text-red-700">->Logout </button>
            </p>
        </div>

    </nav>
    <div class="grid grid-cols-3 gap-4 p-20 m-auto">

    <div class="bg-purple-300  gap-4 p-8  rounded-xl shadow-lg col-span-3">
        
        <div>
            <p class="bg-purple-600 w-12 h-12 rounded-xl"></p>
            <p class="text-gray-500">Welcome Back</p>
            <h1 class="text-2xl font-semibold text-white">Aung <span>👋</span></h1>

        </div>
    </div>
    
        <div class="flex flex-col  rounded-xl shadow-lg bg-gray-900 p-8">
            <img src="../images/correct.png" alt="True" class=" w-10 h-10 rounded-xl">
            <div>
                <p class="text-gray-500">status</p>
                <p class="font-semibold text-white">Authenticate</p>
            </div>

        </div>
        <div class="flex flex-col  rounded-xl shadow-lg  bg-gray-900 p-8">
            <img src="../images/user.jpg" alt="User" class=" w-10 h-10 rounded-xl">
            <div>
                <p class="text-gray-500">Username</p>
                <p class="font-semibold text-white">Aung</p>
            </div>

        </div>
        <div class="flex flex-col  rounded-xl shadow-lg bg-gray-900 p-8">
            <img src="../images/lock.png" alt="Lock" class=" w-10 h-10 rounded-xl">
            <div>
                <p class="text-gray-500">Session</p>
                <p class="font-semibold text-white">Active</p>
            </div>

        </div>



    

    </div>

   
</body>

</html>