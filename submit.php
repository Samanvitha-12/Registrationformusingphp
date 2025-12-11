<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Application Submitted Successfully</h1>
</header>

<div class="output-box">
    <h2>Your Submitted Details</h2>

    <?php
        echo "<p><strong>Name:</strong> " . htmlspecialchars($_POST['name']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($_POST['email']) . "</p>";
        echo "<p><strong>Phone:</strong> " . htmlspecialchars($_POST['phone']) . "</p>";
        echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($_POST['dob']) . "</p>";
        echo "<p><strong>Gender:</strong> " . htmlspecialchars($_POST['gender']) . "</p>";
        echo "<p><strong>Address:</strong><br>" . nl2br(htmlspecialchars($_POST['address'])) . "</p>";
    ?>
</div>

</body>
</html>