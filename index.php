<h1> Logical Operetor 'And ( && )' </h1> 

 
<?php
/*==================================
     Logical Operetor 'And ( && )'
==================================*/

/* 

how And ( && ) operator works:

'And ( && )' operetor 'if'condition er modde use kora hoy. ata use korar benifit holo, akshate 2ta/ multipule condition use kora jai. but akhane 2ta/multipule condition thakle, shob golo condition e match korte hobe. jodi 2tai match kore tahole 'true' output dibe. R jodi jekono akta condition match na kore tahole output a 'false' dekhabe.

example:
*/

$vari1 = "jodi tumi kotor porissrom koro";
$vari2 = "jodi onek study koro";

if ( ( $vari1 == "jodi tumi kotor porissrom koro" ) && ( $vari2 == "jodi onek study koro" ) ) {

   echo "Tahole tumi shofol hobe" ;
}

echo "<br>"; //for break
/*
Note:

condition-1 'true' || condition-2 'false'  ===== false 

condition-1 'false' || condition-2  'true'  ===== false

condition-1 'true' || condition-2 'true'   ===== true

condition-1 'false' || condition-2 'false' ===== false

*/

$username = "Masud";
$password = "1234";

if ( ($username == "abcd") && ($password = "1234") ) {
   echo "Login Successful"; // output ----> false   // as akta condition  match korche but arekta kore nai  ===== false
}


echo "<br>";

if ( ($username == "Majed") && ($password = "9897") ) {
   echo "Login Successful"; // output ----> false   // as 2ta condition e match kore nai  ===== false
}

echo "<br>";

if ( ($username == "Masud") && ($password = "1234") ) {
   echo "Login Successful"; // output ----> true   // as 2ta condition e match koreche   ===== true
}





echo "<br>";

// jokhon amra 'range' use kori, tokhono '&&' use kora hoy. and akhane onek golo condition use kore hoy.

$amount = 1300;

if ( (($amount >= 1500) && ($amount <= 2000)) ) {
   echo "$amount is between 1500 to 2000";

} else if ( (($amount >= 1200) && ($amount <= 1499)) ){
   echo "$amount is between 1200 to 1499";

} else {
   echo "test";
}



?>