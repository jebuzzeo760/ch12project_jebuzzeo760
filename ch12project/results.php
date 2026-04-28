<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/main.css">
    <title>Document</title>
</head>
<body>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form data here

    // Trim whitespace and sanitize the email address
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

     // Database connection details
    $host = "localhost";
    $username = "root";
    $password = "mysql";
    $dbname = "taus_data";

    // Establish connection
    $conn = mysqli_connect($host, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // SQL query to search for the email
    $sql = "SELECT * FROM tbl_student WHERE email = '$email'";

    // Execute the query
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Fetch the data from the result set
        $row = mysqli_fetch_assoc($result);
        
        echo "<div class='message'>Student data: " . $row['firstName'] . " " . $row['lastName'] . " (" . $row['email'] . ")</div>";
    } else {
        echo "<div class='message'>Email not found.</div>";
    }
}
?>

<a href="index.php">Go Back</a>
</body>
</html>