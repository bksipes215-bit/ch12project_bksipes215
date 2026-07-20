<?php
// Bailey Sipes
// July 20, 2026
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Searching a Database with PHP and MySQL</title>
    <link rel="stylesheet" href="styles/main.css">
</head>

<body>

<h1>Searching a Database with PHP and MySQL</h1>

<p>Bailey Sipes</p>

<p><?php echo date("F j, Y"); ?></p>

<form action="results.php" method="POST">

    <label for="email">Student Email:</label><br>

    <input
        type="email"
        id="email"
        name="email"
        required>

    <br><br>

    <input type="submit" value="Search">

</form>

</body>
</html>