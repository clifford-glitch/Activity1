<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $firstNum = 20;
        $secondNum = 10;

        $addition = $firstNum + $secondNum;
        $subraction = $firstNum - $secondNum;
        $multiplication = $firstNum * $secondNum;
        $division = $firstNum / $secondNum;

        $output1 = "The first Number is " . $firstNum . " Your second number is " . $secondNum;
        $output2 = "The result for addition " . $addition . "<br>" . "The result for subraction " . $multiplication . "<br>" . "The result for mutlplication " . $multiplication . "<br>" . "The result for division " . $division;
       
        echo $output1;
        echo $output2;
    ?>
</body>
</html>