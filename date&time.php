<?php

// echo date("d-m-y ==> l");
echo date("d/m/y/l") . "</br>"; 
echo date("d/m/y/l  h:i:s:a") . "</br>";
// Timezone Set Karna
date_default_timezone_set("Asia/Karachi");
echo date("h:i:sa") . "</br>";
date_default_timezone_set("Asia/Dubai");
echo date("h:i:sa"). "</br>";
$time = mktime(10, 00, 0, 4, 1, 2005);
echo date("Y-m-d h:i:sa", $time). "</br>";
// echo $time;
$time = mktime(6, 00, 0, 4, 1, 2025);
echo date("d-m-y h:ia" ,$time). "</br>";

//  "1 January 2030 at 5:30pm" ka timestamp banao

$time = mktime(5, 30, 0, 1, 4, 2030);
echo date("d F y  h:ia" ,$time);
echo "</br>";
$t = strtotime("Next Day");
echo date("d-m-y" ,$t);
echo "</br>";
echo "</br>";

$birth_date = "30-12-2025";
$current_date = time();
$date_in_sec = strtotime($birth_date);
$remainingDays = ceil(($date_in_sec - $current_date) / 86400);
echo $remainingDays;

echo "</br>";
echo "</br>";
//   Check if a coupon expires after 7 days — print "Expired" or "Valid".
$coupon_date = "2025-11-10";
$coupon_date_in_sec = strtotime($coupon_date);
$today_date = time();

$remaining_days = ceil(($today_date - $coupon_date_in_sec) / 86400);

if($remaining_days > 7){
    echo "Expired";
}else{
    echo "Valid";
}

echo "</br>";
echo "</br>";

echo date("y-m-d"); echo "</br>";
echo date("h:i:s");echo "</br>";
echo "[".date("y-m-d h:i:s")."] user logged in";

//  Print countdown for your birthday in days.
 $birth_date = "2026-01-04";
 $birth_date_in_sec = strtotime($birth_date);
 $current_date = time();
 $left_days = ceil(($birth_date_in_sec - $current_date) / 86400); 
 echo $left_days;

echo "</br>";
echo "</br>";

//   Print dates for the next 3 months, same day each week (for scheduling).

$current_date = time();
$starting_date = date( "d-m-y", $current_date);
$day = date("l", $current_date);
$week_date = strtotime("+7 Days", $current_date);
$alarm_day = date( "d-m-y", $week_date);
$end_date = strtotime("+3 Months", $current_date);
$last = date( "d-m-y", $end_date);
// echo date( "d-m-y", $end_date);
// echo "</br>";
// echo $starting_date;
// echo "</br>";
// echo $alarm_day;
// echo "</br>";
// echo $last;
// echo "</br>";
// echo $day;
for($i = $current_date; $i <= $end_date; $i = strtotime("+7 Days", $i)){
    echo date("Y-m-d l", $i) . "</br>";
}
echo "</br>";
echo "</br>";
echo "</br>";
echo "</br>";
echo "</br>";
// Print all Saturdays of next 2 months dynamically.
$today = time();
$current_date = strtotime("Next Day", $today);
$last_date = strtotime("+2 Months", $current_date);
for ($i=$current_date; $i <= $last_date; $i = strtotime("+7 Days", $i)) { 
    echo date("Y-m-d l", $i) . "</br>";
}
echo "</br>";
echo "</br>";
echo "</br>";

//  Generate expiry date for a subscription 30 days from today.

$current_date = time();
$expirey_date = strtotime("+1 Month", $current_date);
echo date("d-m-Y", $expirey_date);

echo "</br>";
echo "</br>";
//  Print “Product added X days ago” for a product added on 2025-11-30.
$current_date = time();
$today_date = date("Y-m-d", $current_date);
$p_date = "2025-11-30";
$today_timestamp = strtotime($today_date);
$product_timestamp = strtotime($p_date);
$difference =  ceil(($today_timestamp - $product_timestamp)/86400);
echo $difference;

echo "</br>";
echo "</br>";

// DD/MM/YYYY (15/01/2024)
$date = time();
echo date("l-d-m-y", $date);
echo "</br>";
$date = strtotime("+100 Days", $date);
echo date("l-d-m-y", $date);
echo "</br>";
$date = time();
$x = date("Y",$date);
// $year = strtotime($x);
   if($x % 4 == 0){
    echo "Leap Year";
   }else{
    echo "Not Leap Year";
   }
// echo date("Y", $date);

//   Create a function that calculate the birth-date.
// $data = "04-01-2005";
// $current_date = time();
echo "</br>";
echo "</br>";
// function birth_date($data){
//     $current_date = time();
//     $data_in_sec = strtotime($data, $current_date);
//     $birth_date_cal = ceil(($data_in_sec - $current_date) / 86400);
//     $data = $birth_date_cal;
//     return $data;
// }
// echo birth_date("04-01-2026");

echo "</br>";
echo "</br>";

// Working Days Calculator
// Create a function that calculates working days between two dates (exclude weekends):

function getWorkingDays($startDate, $endDate) {
   $startDate = strtotime($startDate);
//    $start = ceil($startDate / 86400);
   $endDate =  strtotime($endDate);
//    $end = ceil($endDate / 86400);
//    echo $startDate;
   echo "</br>";
//    echo $endDate;
   for($i = $startDate; $i <=  $endDate; $i +=86400){
    echo $i . "</br>";
    // $x = date("d-m-Y",$i);
    // $data = strtotime("+1 Day",$x);
    // $check = date("d-m-Y",$data);
    // if($check <= 5){
    //     // echo date("d-m-Y",$check);
    //     echo $check . "</br>";
    // }
   }
}
getWorkingDays("2025/10/10", "2025/10/25");
?>