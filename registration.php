<?php
    include("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><center>Registration form</center></h1>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" >
        <label >Username: <br></label>
        <input type="text" name="username" > <br>
        <label >Password: <br></label>
        <input type="password" name="password" ><br><br>
        <input type="submit" name="submit" >

    </form>

</body>
</html>

<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = filter_input(INPUT_POST,"username", FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST,"password", FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty($username)){
            echo"Enter the username";
        }
        elseif(empty($password)){
            echo"Enter the password";
        }
        else{
            $hash=password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users(user,password) VALUES ('$username','$hash')";
            try{
            mysqli_query($conn,$sql);
            echo"You are registered";
            }
            catch(mysqli_sql_exception){
                echo"Name already taken";
            }
        }
    }

    mysqli_close($conn);
?>