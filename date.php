<?php
// date() function use for current year or day or month
echo "today is ".date("d-m-y")."<br>";
echo "today is ".date("d/m/y")."<br>";
echo "today is ".date("d.M.y")."<br>";
echo "today is ".date("d/m/Y/l")."<br>";
echo date("D");
echo "<br>";
?>
<?php
//date() function use for current time 
// H function is use for 00 to 24 hour 
// h function is use for 01 to 12 hour
// i function is use for minutes
// s function is use for second
// a function is use for am or pm  
echo date("h:i:s a");
echo "<br>";
?>
<?php
 date_default_timezone_set("Asia/kolkata");
 echo date("h:i:s a");
echo "<br>";
?>
<?php
$past = mktime(24,2,14,11,11,2000);
echo date("H:i:s a d-m-Y e",$past);
echo "<br>";
?>
<?php
$date = date_create("17-09-2025");
echo date_format($date,"l");
echo "<br>";
?>
<?php
$date = strtotime("next saturday");
echo  date("d-m-Y",$date);
echo "<br>";

?>
<?php
$date = strtotime("next week");
echo date("d-m-Y",$date);

?>