
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center h-screen w-full bg-slate-300 ">
    <form class="p-8 bg-white rounded-2xl w-1/3 max-w-screen " action="welcome.php" method="GET">
        <div class="flex justify-center  items-center flex-col py-3 ">
            <img src="../images/user.jpg" class="w-12 h-12 rounded-full " />
            <h1 class="text-2xl font-bold text-center ">Tell Us About Yourself</h1>
            <p>Fill in your details below</p>
        </div>

        <div class="flex flex-col ">

            <label for="name" class="mb-2 font-bold">Your Name</label>
            <input type="name" id="name" name="name" placeholder="e.g.John Doe" required class="p-2 ring-2 rounded-lg  hover:ring-gray-300 mb-4 border">
        </div>
        <div class="flex flex-col">

            <label for="color" class="mb-2 font-bold">Favorite Color</label>
            <input type="text" id="color" name="color" required placeholder="e.g.Blue" class="p-2  rounded-lg hove:ring-gray-300 ring-2 mb-8 border">
        </div>
        <button type="submit" class="py-2 w-full bg-blue-800 text-white font-bold rounded-lg hover:bg-blue-600 text-center">
            Submit->
        </button>


    </form>
</body>

</html>