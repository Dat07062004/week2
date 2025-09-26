<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hello World php</title>
</head>
<body>
    <p><?php
    function hello() 
    {
        echo "Hello, World<br />";
    }
    hello();

    $theMonth = date("n");
    echo "The month is $theMonth<br />";

    if ($theMonth == "8") {
        echo "It's August, so it's really hot.<br />";
    } else {
        echo "Not August, so at least not in the peak of the heat.<br />";
    }

    function Rectangle($w, $h) {
        
        $area = $w * $h;
        echo "A rectangle of width $w and height $h has an area of $area.";
    }

    $result = Rectangle(5, 8);
    ?></p>
    

</body>
</html>