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

if (isset($_POST["submit"])) {
    if (isset($_POST["pizza"])) {
        echo "You liked Pizza! <br>";
    }
    if (isset($_POST["hamburger"])) {
        echo "You liked hamburger! <br>";
    }
    if (isset($_POST["hotDog"])) {
        echo "You liked hotDog! <br>";
    }
    if (isset($_POST["taco"])) {
        echo "You liked taco! <br>";
    }


    if (empty($_POST["pizza"])) {
        echo "You Don't liked pizza! <br>";
    }
    if (empty($_POST["hamburger"])) {
        echo "You Don't hamburger! <br>";
    }
    if (empty($_POST["hotDog"])) {
        echo "You Don't hotDog! <br>";
    }
    if (empty($_POST["taco"])) {
        echo "You Don't taco! <br>";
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

if (isset($_POST["login"])) {
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $age = filter_input(INPUT_POST, "age", FILTER_SANITIZE_NUMBER_INT);
    echo "Hello {$username} <br>";
    echo "Age: {$age}";
}
?> 
....................................................................................................
-->

<!-- <?php
// include() = Copies the content of a file (php/html/text)
//              and includes it in your php file.
//              Sections of our website become reusable
//              Changes only need to be made in one place

            include("header.html");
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

    // cookie = Information about a user stored in a user's web-browser
    //          targeted advertisements, browsing preferences, and
    //          other non-sensitive data
    //          F12 -> applications to view cookies

    setcookie("fav_food", "pizza", time() + (86400 * 2), "/");
    setcookie("fav_drink", "coffee", time() + (86400 * 3), "/");
    setcookie("fav_dessert", "ice cream", time() + (86400 * 4), "/");
    
    foreach($_COOKIE as $key => $value){
        echo"{$key} = {$value} <br>";
    }
    

    if(isset($_COOKIE["fav_food"])){
        echo"BUY SOME {$_COOKIE["fav_food"]} !!!";
    }
    else{
        echo"I don't know your favorite food";
    }
?>
....................................................................................................
-->

