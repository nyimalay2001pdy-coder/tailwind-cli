<?php
$destinations = [
    [
        "image" => "images/picture1.jpg",
        "city" => "Rome, Italy",
        "price" => "$5.42k",
        "trip" => "10 Days Trip"
    ],
    [
        "image" => "images/picture2.jpg",
        "city" => "London, UK",
        "price" => "$4.2k",
        "trip" => "12 Days Trip"
    ],
    [
        "image" => "images/picture3.jpg",
        "city" => "Full Europe",
        "price" => "$15k",
        "trip" => "28 Days Trip"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Destinations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white min-h-screen flex justify-center py-8">

    <div class="max-w-6xl w-full px-6">

        
        <div class="text-center mb-12">
            <p class="text-gray-700 font-medium">Top Selling</p>
            <h1 class="text-5xl font-bold text-gray-900 mt-2">
                Top Destinations
            </h1>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php foreach($destinations as $destination): ?>

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:scale-105 transition duration-300">

                    
                    <img 
                        src="<?php echo $destination['image']; ?>" 
                        alt="<?php echo $destination['city']; ?>"
                        class="w-full h-72 object-cover"
                    >

                     
                    <div class="p-5">

                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <?php echo $destination['city']; ?>
                            </h2>

                            <span class="text-gray-500 font-medium">
                                <?php echo $destination['price']; ?>
                            </span>
                        </div>

                        <div class="flex items-center gap-2 mt-4 text-gray-500">
                            <span class="inline-block -rotate-45">➤</span>
                            <p><?php echo $destination['trip']; ?></p>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</body>
</html>