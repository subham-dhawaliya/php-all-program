<?php
// print_r($_FILES);
echo  $_name = $_FILES['upload']['name'];
echo "<br>";
echo $tmp_name = $_FILES['upload']['tmp_name'];
if(move_uploaded_file($tmp_name,$_name));{
    echo "file is uplodes";
}
// else{
//     echo "file is not uplodes";
// }
?>