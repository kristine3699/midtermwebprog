<?php
$age = 0;
$gender = "";

if ($gender == "female"){
    if ($age == 18){
        echo "You are a $gender Debutant!";
    }else {
         echo "You are NOT $gender Debutant!";
    }
}
elseif ($gender == "male"){
    if ($age ==21){
        echo "You are a $gender Debutant!";
    }else {
         echo "You are NOT $gender Debutant!";
    }
}
else{
     echo "INPUT AGE AND GENDER";
}

?>