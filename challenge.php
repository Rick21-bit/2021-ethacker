<?php
require_once "db/setup.php";

$message = "";
$flag = "FLAG{SQL_INJECTION_MASTER_2021}";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $db = getDB();

    // intentionally vulnerable query do not use in production
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $db->query($query);

    $user = $result->fetchArray(SQLITE3_ASSOC);

    if($user){
        if($user["role"] === "admin"){
            $message = "<div class='alert alert-success'>welcome admin. here is your flag: <strong>$flag</strong></div>";
        } else {
            $message = "<div class='alert alert-info'>welcome " . $user["username"] . ". you are a normal user.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>invalid login</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sql injection challenge</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">ethacker</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2>challenge 1: sql injection</h2>
                <p>try to login as admin and capture the flag</p>

                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>username</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">login</button>
                </form>

                <div class="hint mt-4">
                    <strong>hint:</strong> the login query is built directly from your input.
                </div>
            </div>
        </div>
    </div>
</body>
</html>
