<!-- <?php
        //isset() = Returns TRUE if a variable is declared and not null;
        //empty() = Returns TRUE if a variable is not declared, false, null 

        $username = "Pritam";

        // if(isset($username)){
        //     echo"This variable is set";
        // }
        // else{
        //     echo"This variable is NOT set";
        // }

        if (empty($username)) {
            echo "This variable is empty";
        } else {
            echo "This variable is NOT empty";
        }
        ?> 
...................................................................
-->


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="basics.php" method="post">
    <input type="radio" name="credit_Card" value="Visa">Visa<br>
    <input type="radio" name="credit_Card" value="MasterCard">MasterCard<br>
    <input type="radio" name="credit_Card" value="American Express">American Express<br>
    <input type="submit" name="confirm" value="confirm"><br>

    </form>
</body>
</html>

<?php
//Radio buttons in php

if (isset($_POST["confirm"])) {

    if (isset($_POST["credit_Card"])) {

        $credit_card = $_POST["credit_Card"];
    } else {
        echo "Please make a selection";
    }

    switch ($credit_card) {
        case "Visa":
            echo "You selected Visa";
            break;
        case "MasterCard":
            echo "You selected MasterCard";
            break;
        case "American Express":
            echo "You selected American Express";
            break;
        default:
            echo "select first";
    }
}

?> 
................................................................................
-->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="basics.php" method="post">
    <input type="checkbox" name="pizza" value="Pizza">Pizza <br>
    <input type="checkbox" name="hamburger" value="Hamburger">Hamburger <br>
    <input type="checkbox" name="hotDog" value="HotDog">HotDog <br>
    <input type="checkbox" name="taco" value="Taco">Taco <br>

    <input type="submit" name="submit"><br>
    </form>
</body>
</html>

<?php
//CHECK BOXES

// if (isset($_POST["submit"])) {
//     if (isset($_POST["pizza"])) {
//         echo "You liked Pizza! <br>";
//     }
//     if (isset($_POST["hamburger"])) {
//         echo "You liked hamburger! <br>";
//     }
//     if (isset($_POST["hotDog"])) {
//         echo "You liked hotDog! <br>";
//     }
//     if (isset($_POST["taco"])) {
//         echo "You liked taco! <br>";
//     }


//     if (empty($_POST["pizza"])) {
//         echo "You Don't liked pizza! <br>";
//     }
//     if (empty($_POST["hamburger"])) {
//         echo "You Don't hamburger! <br>";
//     }
//     if (empty($_POST["hotDog"])) {
//         echo "You Don't hotDog! <br>";
//     }
//     if (empty($_POST["taco"])) {
//         echo "You Don't taco! <br>";
//     }
// }


?>
................................................................................
-->

<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="basics.php" method="post">
        username:<br>
        <input type="text" name="username"><br>
        age:<br>
        <input type="text" name="age"><br>
        <input type="submit" name="login" value="login">
    </form>

</body>

</html>

<?php
// SANITIZE or VALIDATE input

// if (isset($_POST["login"])) {
//     $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
//     $age = filter_input(INPUT_POST, "age", FILTER_SANITIZE_NUMBER_INT);
//     echo "Hello {$username} <br>";
//     echo "Age: {$age}";
// }
?> 
....................................................................................................
-->

<!-- <?php
        // include() = Copies the content of a file (php/html/text)
        //              and includes it in your php file.
        //              Sections of our website become reusable
        //              Changes only need to be made in one place

        // include("header.html");
        ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
            This is the home page <br>
            Welcome dude!!!
</body>

</html>

<?php
include("footer.html");
?> 
....................................................................................................
-->

<!-- <?php

        // // cookie = Information about a user stored in a user's web-browser
        // //          targeted advertisements, browsing preferences, and
        // //          other non-sensitive data
        // //          F12 -> applications to view cookies

        // setcookie("fav_food", "pizza", time() + (86400 * 2), "/");
        // setcookie("fav_drink", "coffee", time() + (86400 * 3), "/");
        // setcookie("fav_dessert", "ice cream", time() + (86400 * 4), "/");

        // foreach ($_COOKIE as $key => $value) {
        //     echo "{$key} = {$value} <br>";
        // }


        // if (isset($_COOKIE["fav_food"])) {
        //     echo "BUY SOME {$_COOKIE["fav_food"]} !!!";
        // } else {
        //     echo "I don't know your favorite food";
        // }
        ?>
....................................................................................................
-->
<!-- 
<?php
// session_start();


// if (isset($_POST["login"])) {

//     if (!empty($_POST["username"]) && !empty($_POST["password"])) {
//         $_SESSION["username"] = $_POST["username"];
//         $_SESSION["password"] = $_POST["password"];

//         header("Location: home.php");
//     }
    // else{
    //     echo "Missing username/password <br>";
    // }
// }

// $_SESSION["username"] = "Pritam";
// $_SESSION["password"] = "123";

// echo $_SESSION["username"]."<br>";
// echo $_SESSION["password"]."<br>";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Form</title>
</head>

<body style="margin:0; font-family:Arial, sans-serif; background:#f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh;">

    <div style="background:white; padding:30px; width:320px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2);">

        <h2 style="text-align:center; margin-bottom:20px;">Login</h2>

        <form action="basics.php" method="post">

            <label style="font-weight:bold;">Username</label><br>
            <input type="text" name="username"
                style="width:100%; padding:10px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">

            <label style="font-weight:bold;">Password</label><br>
            <input type="password" name="password"
                style="width:100%; padding:10px; margin-top:5px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">

            <input type="submit" name="login" value="login"
                style="width:100%; padding:10px; background:#007bff; color:white; border:none; border-radius:5px; cursor:pointer; font-size:16px;">
            
        </form>

    </div>

</body>

</html>
......................................................................................
-->

<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
        username:<br>
        <input type="text" name="username">
        <input type="submit" name="submit"><br>
    </form>
</body>

</html>

<?php

// $_SERVER = SGB that contains headers, paths, and script locations.
//            The entries in this array are created by the web server.
//            Shows nearly everything you need to know about the current web page env.

// foreach($_SERVER as $key => $value){
//     echo"{$key} = {$value} <br>";
// }
?> 
....................................................................................................
-->
<!-- 
<?php
// HASHING: 
// $password = "Pizza123";

// $hash = password_hash($password, PASSWORD_DEFAULT);

// if (password_verify("Pizza123", $hash)) {
//     echo "You are logged in";
// } else {
//     echo "Incorrect password";
// }
?> 
....................................................................................................
-->

<!-- <?php
    //PHP insert into mysql

    // include("database.php");
    
    // $sql = "INSERT INTO users (user,password)
    //         VALUES ('pritam','pritam1')";

    // mysqli_query($conn,$sql);

    // mysqli_close($conn);
?>
....................................................................................................
-->


<!-- <?php
    // include("database.php");
    
    // $sql = "SELECT * FROM users WHERE user = 'pritam' ";
    // $result = mysqli_query($conn,$sql);

    // if(mysqli_num_rows($result)>0){
    //         $row = mysqli_fetch_assoc($result);
    //         echo $row["id"]. "<br>";
    //         echo $row["user"]. "<br>";
    //         echo $row["reg_date"]. "<br>";
    // }

    // mysqli_close($conn);
?> 
....................................................................................................
-->

