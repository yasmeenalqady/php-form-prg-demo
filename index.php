<?php
// index.php

declare(strict_types=1);

// Display current server time in the format HH:MM:SS
$serverTime = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Application</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Current Server Time:
            <span class="text-blue-600"><?php echo $serverTime; ?></span>
        </h1>

        <!-- Form uses POST because we are sending user-specific data (name, color)
             which should not be visible in the URL for privacy & security reasons. -->
        <form action="result.php" method="POST" class="space-y-4">
            <div>
                <label for="name" class="block text-gray-700 font-medium">Your Name:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label for="color" class="block text-gray-700 font-medium">Favorite Color:</label>
                <select
                    id="color"
                    name="color"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="">-- Select a Color --</option>
                    <option value="red" class="text-red-500">Red</option>
                    <option value="blue" class="text-blue-500">Blue</option>
                    <option value="green" class="text-green-500">Green</option>
                    <option value="orange" class="text-orange-500">Orange</option>
                    <option value="purple" class="text-purple-500">Purple</option>
                    <option value="pink" class="text-pink-500">Pink</option>
                    <option value="black" class="text-black">Black</option>
                </select>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200"
            >
                Submit
            </button>
        </form>
    </div>

</body>
</html>
