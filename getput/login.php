<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 flex justify-center items-center min-h-screen">
    <div class="w-1/3  p-8 bg-white  shadow-2xl  rounded-xl m-auto">
        <h1 class="font-semibold text-center text-4xl">Secure Login</h1>

        <form action="process.php" method="POST" class=" py-4 gap-5 flex flex-col">

            <label for="email" calss="font-bold  ">Email</label>
            <input type="email" id="email" name="user_email" required class="border w-full rounded-lg h-12 p-2 ">


            <label for="password" calss="font-bold ">Password</label>
            <input type="password" id="password" name="user-password" required class="border w-full rounded-lg h-12 p-2 ">

            <button type=" submit" class=" bg-blue-600 text-white border w-full rounded-lg h-12 mt-4 cursor-pointer ">Login</button>
        </form>

    </div>

</body>

</html>