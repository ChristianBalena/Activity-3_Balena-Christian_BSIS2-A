<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset = "UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity #3</title> 
</head>

<?php 
    $baleña_ctwa = 91;
    $baleña_dcn = 92;
    $baleña_mad = 90;
    $baleña_rlw = 95;
    $baleña_sts = 94;
    $baleña_average = ($baleña_ctwa + $baleña_dcn + $baleña_mad + $baleña_rlw + $baleña_sts) / 5;


if ($baleña_average >= 74.5){
    $baleña_remarks = "Passed";
}
else{
     $baleña_remarks = "Failed";
}

if ($baleña_average >= 90){
    $baleña_grade = 'A';
}
elseif ($baleña_average >= 80){
    $baleña_grade = 'B';
}
elseif ($baleña_average >= 70){
    $baleña_grade = 'C';
}
elseif ($baleña_average >=60){
    $baleña_grade = 'D';
}
else{
    $baleña_grade = 'F';
}
    
echo "<b>CT-WA 213: </b>" . $baleña_ctwa . "<br>";
echo "<b>IS-DCN 213: </b>" . $baleña_dcn . "<br>";
echo "<b>CT-MAD 213: </b>" . $baleña_mad . "<br>";
echo "<b>GE-RLW 213: </b>" . $baleña_rlw . "<br>";
echo "<b>GE-STS 213: </b>" . $baleña_sts . "<br>";
echo"<br>";

echo "<b>Average: </b> "  . $baleña_average . "<br>";
echo "<b>Remarks: </b>"  . $baleña_remarks . "<br>";
echo "<b>Academic grade: </b>"  . $baleña_grade . "<br>";
?>
