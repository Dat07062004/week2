<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Types</title>
</head>
<body>
    <?php
    $myString = "This is a string";
    $myInt = 56;
    $myNull = NULL;
    $myFloat = 6.23;

    echo "String data is: $myString <br/>";
    echo "Integer data is: $myInt <br/>";
    echo "Null data is: $myNull <br/>";
    echo "Float data is: $myFloat <br/>";
    echo '$myInt <br/>';

    function tester() {
        echo "This is my first function which I am going to call twice";
    }
    tester(); ?>
    <p> ********** Here is some HTML ********** </p>
    <p> *** And now I will use PHP function again *** </p>
    <?php tester(); ?>
<br>
    <?php
    function addNumber ($a, $b, $c)
    {
        $total = $a + $b + $c;
        echo ("$a + $b + $c = $total");
    }
    addNumber(5, 12, 15); ?>

    <?php
    $txt1="Hello World!";
    $txt2="What a nice day!";
    echo $txt1 . "". $txt2; ?>

    <?php
    $theDay = date("l");
    echo "The day is $theDay<br />";
    $theMonth = date("F");
    echo "The month is $theMonth<br />";
    $t = date("H");

    if ($t < "13") {
        echo "Good morning to you!";
    } else {
        echo "Good afternoon to you!";
    }
    ?>
</body>
</html>