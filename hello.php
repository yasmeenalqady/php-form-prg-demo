<?php
// hello.php

declare(strict_types=1);

// GET is used here because the name is just a display preference,
// not sensitive information, and we want it visible/bookmarkable.
$name = htmlspecialchars($_GET['name'] ?? 'Guest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hello Page</title>
</head>
<body>
    <h1>Hello, <?php echo $name; ?>!</h1>
</body>
</html>
