<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
    <style>
h1 {
  font-size: 50px;
}

span {
  color: #7494ec;
}

.box p {
  font-size: 22px;
}

.box button {
  display: block;
  width: 300px;
  margin: 0 auto;
}

    </style>
</head>

<body style="background: #fff;">

    <div class="box">
        <h1>Welcome, <span><?php echo $_SESSION['name']; ?></span></h1>
        <p>This is an <span>admin</span> page</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>

</body>
</html>
