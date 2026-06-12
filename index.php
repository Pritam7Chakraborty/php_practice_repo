<!DOCTYPE html>
<html>
<body>

<h2>PHP Practice</h2>

<a href="basics.php">Basics</a><br>
<a href="home.php">Home</a><br>
<a href="about.php">About</a><br>

</body>
</html>
<!-- class 1
<?php
echo "I love pizza <br>";
echo "IT's really good";
//man 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br>
    <button> Order a pizza</button>
</body>
</html>

..................................................................................................
-->


<!-- <?php
        //VARIABLE

        //STRINGS:
        $name = "Pritam";

        echo $name;
        echo "<br>Hello {$name}<br>";

        //Integers:
        $age = 22;

        echo "My age is {$age} <br>";

        //Floats
        $marks = 98.3;
        $price = 4.99;

        echo "Your pizza is \${$price}<br>";
        echo "You got {$marks} in math <br>";

        //Booleans:
        $employed = true;

        echo "Employment status {$employed}";


        ?>
.................................................................................................... 
-->

<!-- <?php
        //Increment/ Decrement operators:

        $counter = 10;

        $counter++;
        echo $counter;

        echo "<br>";

        $counter--;
        $counter += 2;
        echo $counter;
        echo "<br>";


        //Operator Precedence(Follows BODMAS)

        $total = 1 + 2 - 3 * 4 / 5 ** 6;
        echo $total;

        ?>
....................................................................................................
-->


<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="index.php" method="post">
        <label>username: </label><br>
        <input type="text" name="username"><br>
        <label>password: </label><br>
        <input type="password" name="password"><br>
        <input type="submit" value="Log in">
    </form>
</body>

</html>

<?php
// $_GET, $_POST = special variables used to collect data from an HTML form
//                  data is sent to the file in the action attribute of <form>
//                  <form action="some_file.php" method="get">

//$_GET =  Data is appended to the url
//         NOT SECURE
//         char limit
//         Bookmark is possible w/ values
//         GET requests can be cached
//         Better for a search page

//$_POST = Data is packaged inside the body of the HTTP request
//         MORE SECURE
//         No data limit
//         Cannot bookmark
//         GET requests are not cached
//         Better for submitting credentials
    echo "{$_POST["username"]} <br>";
    echo "{$_POST["password"]} <br>";
?> -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label >quantity: </label><br>
        <input type="text" name="quantity">
        <input type="submit" value="total">
    </form>
</body>
</html>

<?php
    $item = "pizza";
    $price = 5.99;
    $quantity =  $_POST["quantity"];
    $total = $quantity * $price;

    echo"You have ordered {$quantity} X {$item}/s <br>";
    echo"Your total is : \${$total}";
?> 
....................................................................................................
-->


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head> 
<body>
    <form action="index.php" method="post">
    <label >X: </label><br>
    <input type="text" name="X">
    <input type="submit" value="total"><br><br><br><br>

    <label >OUTPUT: </label><br>
    <label >Radius: </label><br>
    <input type="text" name="radius">
    <input type="submit" value="Calculate"><br>

</body>
</html>

<?php
    // $x= $_POST["X"];

    // $total = null;
    // $total = abs($x);
    // $total = round($x);

    $radius = $_POST["radius"];
    $circumference = null;
    $circumference = 2 * pi() * $radius;

    // echo $total;
    echo"circumference = {$circumference}cm <br>";
?>
....................................................................................................
-->

<!-- <?php
    //IF- ELSE
    $age = 25;
    if($age>=18){
        echo"You may enter this site";
    }
    else if($age==0){
        echo"You were just born";
    }
    else{
        echo"You must be 18+ to enter";
    }
?>
....................................................................................................
-->

<!-- <?php
    //LOOPS
    // for($i =0; $i<=100; $i++){
    //     // echo $i . "<br>";
    // }

    $counter =0;
    while($counter <10){
        $counter++;
        echo $counter . "<br>";
    }

?>
.................................................................................................... 
-->


<!-- <?php
    //Arrays: 

    $foods = array("apple","banana","lichi","coconut","beryy");

    echo $foods[0]."<br>". "<br>";
    // array_pop($foods);
    // array_shift($foods);
    $rev_foods = array_reverse($foods);
    

    array_push($foods,"Pineapple");
    foreach($foods as $food){
        echo $food . "<br>";
    }
    echo "<br> ". count($foods). "<br>". "<br>";

    foreach($rev_foods as $food){
        echo $food . "<br>";
    }
?>
....................................................................................................
-->

<!-- <?php
    //Associative array = An array made of key => value pairs
    //Countries => capitals
    //id => userName
    //item => price

    $capitals = array("USA"=>"Washington DC",
                       "JAPAN"=>"Kyoto",    
                       "INDIA"=>"New Delhi");
    foreach($capitals as $key=>$value){
        echo "{$key} = {$value} <br>";
    }
?> 
....................................................................................................
-->

<!-- <?php
    //Functions

    function happy_birthday(){
        echo"Happy birthday to you";
    }

    happy_birthday();
?>
....................................................................................................
-->

<!-- <?php
    $username = "Bro The Code";
    $phone = "123-456-7890";

    //$username = strtolower($username);
    //$username = strtoupper($username);
    //$username = trim($username);
    //$username = str_pad($username, 20, "0");
    //$phone = str_replace("-", "", $phone);
    //$username = strrev($username);
    //$username = str_shuffle($username);
    //$equals = strcmp($username, "Bro Code");
    //$count = strlen($phone);
    //$index = strpos($phone, "-");
    //$firstname = substr($username, 0, 3);
    $lastname = substr($username, 4);

    echo $lastname;
?> -->
