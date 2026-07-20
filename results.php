<?php
// Bailey Sipes
// July 20, 2026
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
</head>

<body>

<h1>Student Search Results</h1>

<?php
// Check that the form was submitted using the POST method.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Remove extra spaces and sanitize the submitted email.
    $email = trim($_POST["email"]);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Connect to the local taus_data database.
    $connection = mysqli_connect(
        "localhost",
        "root",
        "mysql",
        "taus_data"
    );

    // Stop the script if the database connection fails.
    if (!$connection) {
        die('<div class="message">Database connection failed: '
            . mysqli_connect_error() . '</div>');
    }

    // Prepare a secure query that searches for the student's email.
    $query = "SELECT firstName, lastName, email
              FROM tbl_student
              WHERE email = ?";

    $statement = mysqli_prepare($connection, $query);

    mysqli_stmt_bind_param($statement, "s", $email);
    mysqli_stmt_execute($statement);

    $result = mysqli_stmt_get_result($statement);

    // Display the student's information if a matching email is found.
    if (mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);

        echo '<div class="message">';
        echo '<p>Student found:</p>';
        echo '<p>Name: '
            . htmlspecialchars($student["firstName"]) . ' '
            . htmlspecialchars($student["lastName"]) . '</p>';
        echo '<p>Email: '
            . htmlspecialchars($student["email"]) . '</p>';
        echo '</div>';
    } else {
        echo '<div class="message">';
        echo '<p>The email address was not found.</p>';
        echo '</div>';
    }

    mysqli_stmt_close($statement);
    mysqli_close($connection);

} else {
    echo '<div class="message">';
    echo '<p>Please submit the search form first.</p>';
    echo '</div>';
}
?>

<p><a href="index.php">Return to the search page</a></p>

</body>
</html>