<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once 'Classes/Car.php';

        $car02 = new Car("Bmw","Green");
        $car02->setBrand("volvo");
        echo $car02->getBrand();
    ?>
</body>
</html>