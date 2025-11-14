<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $Firtsname = "Clifford john";
        $Lastname = "Dela Cerna";
        $Middlename = "Hermetano";
        $Adress = "CDO"; 
        $Sex = "Male"; 
        $Birthyear = 2005;
        $Age = 2025 - $Birthyear;

        $outputnum1 = "Name " . $Firtsname . " " . $Lastname . "I am a " . $Sex . "<br>";
        $outputnum2 = "i am " . $Age . "years old " . "<br>";
        $outputnum3 = "I live in " . $Adress;
        
        echo $outputnum1;
        echo $outputnum2;
        echo $outputnum3;
        
    ?>
</body>
</html>