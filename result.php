<?php
// result.php

declare(strict_types=1);

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST data (sent securely without exposing it in the URL)
    $name = htmlspecialchars($_POST['name']);
    $color = htmlspecialchars($_POST['color']);

    // Redirect to display page with GET parameters for cleaner URL after submission
    // POST + Redirect helps prevent form resubmission on page refresh (PRG pattern)
    header("Location: result.php?name={$name}&color={$color}", true, 303); // 303 = See Other
    exit();
}

// Display greeting using GET data after redirection
// Using GET here is fine because the data is now safe to display in the URL
$name = $_GET['name'] ?? 'Guest';
$color = $_GET['color'] ?? 'black';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Hello, <span class="text-blue-600"><?php echo $name; ?></span>!
        </h1>

        <p class="text-lg" style="color: <?php echo $color; ?>">
            Your favorite color is <span class="font-semibold"><?php echo $color; ?></span>.
        </p>

        <a href="index.php" class="inline-block mt-6 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
            Go Back
        </a>
    </div>

</body>
</html>
