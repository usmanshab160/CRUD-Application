<?php

// Ek school ya company me 50 employees/students ne attendance mark ki.
// Hame for loop ke through sab ka record check karna hai:
// IF: Agar user ki entry time 9:00 AM se pehle hai → Present 
// ELSE IF: Agar 9:00 AM se late hai → Late 
// ELSE: Agar user ka record hi nahi mila → Absent 
// Aur akhir me total present, late aur absent bhi count karne hain.

// $attendance = [
//    ["name" => "Adil", "time" => "08:45"],
//    ["name" => "Bilal", "time" => "09:10"],
//    ["name" => "Hamza", "time" => ""],   // no record
//    ["name" => "Ali",   "time" => "08:55"]
// ];
// for($i=0; $i<count($attendance); $i++){
// $name = $attendance[$i]["name"];
// $time = $attendance[$i]["time"];
//     if($time <= "09:00"){
//         echo "$name is present<br>";
//     }
//     elseif($time == ""){
//         echo "$name is absent<br>";
//     }
//     else{
//         echo "$name is late<br>";
//     }
// }

// echo "</br>";
// echo "</br>";
// $sum = 0;
// $arr = [12, 63, 83, 34, 38];
//  for ($i=0; $i <= 4 ; $i++) { 
//     echo $arr[$i]."</br>";
//     $sum += $arr[$i];
//  }
//  echo $sum;

//  echo "</br>";
//  echo "</br>";
//  echo "</br>";
// //                         Index Array

// echo "Index Array";
//  echo "</br>";
//  echo "</br>";
//  echo "</br>";

// $array = ["Usman","Faisal", "Affan", "Faizan", "Ali", "Moaz", "Hamza"];
// // foreach($array as $iv => $x ){
// //     echo "$iv ==> $x </br>";
// // }
// $iv = count($array);
// for ($i=0; $i <$iv ; $i++) { 
//     echo "Index Number: $i. And Value is ==> $array[$i]";
//     echo "</br>";
// }


// $frunit = ["Apple","Pine-Apple", "Banana", "Orange", "Date", "Fig", "Water-Melon"];
// array_push($frunit, "Gava", "Mango", "Grapes");
// $string_data = implode(" | ", $frunit);
// $array_data = explode("|", $string_data);
// echo "$string_data </br>";
// print_r($array_data);
// $remove_item_last = array_pop($frunit);
// $remove_item_first = array_shift($frunit);
// unset($frunit[5]);
// array_values($frunit);
// if(in_array("Banana",$frunit)){
//     echo "This is available";
// }else{
//     echo "Sorry! This is not available";
// }
// echo "</br>";
// $ass_items_start = array_unshift($frunit, "Cheary", "Dragon-Fruit");
// for($i = 0; $i < count($frunit); $i++){
//     echo "Index Number: $i => $frunit[$i] </br>";
//     }

//    echo "Remove last item is: $remove_item_last </br>";
//    echo "Remove First item is: $remove_item_first";
//    echo "Add more items in the start of the array is: ";

//    echo "</br>";
//    echo "</br>";

//    echo "Index Array Practice Questions";
   
//    echo "</br>";
//    echo "</br>";

   // Create an indexed array $cars with "Toyota", "Honda", "Suzuki". Print the second item.

//    $cars = ["Toyota", "Honda", "Suzuki"];
//    print_r($cars[1]);
//    echo "</br>";
//    unset($cars[0]);
//    unset($cars[2]);
//    $cars = array_values($cars);
//    for ($i=0; $i < count($cars) ; $i++) { 
//     echo "Index Value is $i and the result is $cars[$i]";
//    }
   //   Add "Kia" to the end of $cars. Print the total number of cars.
//    $cars = ["Toyota", "Honda", "Suzuki"];
//    array_push($cars, "Kia");
//    print_r($cars);
   //  Remove the first element from $cars and print the whole array.
//    $cars = ["Toyota", "Honda", "Suzuki"];
//    array_shift($cars);
//    print_r($cars);

//   Given $nums = [4, 7, 10, 3], write code to compute and print the sum.

// $nums = [4, 7, 10, 3];
// $sum = 0;
// for ($i=0; $i < count($nums); $i++) { 
//     $data = $nums[$i];
//     $sum += $data;
// }
// echo $sum;

// Given $names = ["Ali","Usman","Sara"], print each name with its index: Index 0: Ali etc.

// $names = ["Ali","Usman","Sara", "Faisal"];
// for ($i=0; $i < count($names); $i++) { 
//     echo "Index Number $i and the value is $names[$i] </br>";
// }

// Sort $nums "$nums = [4, 7, 10, 3, 33, 99,1]"in ascending order and print the sorted array.
// $nums = [4, 7, 10, 3, 33, 99,1];
// sort($nums);

// for ($i=0; $i < count($nums); $i++) { 
//     echo "$nums[$i] </br>";
// }


// Create an indexed array of 10 fruits.
// Print the first, last, and middle fruit.

// $fruit = ["Mango", "Apple", "Fig", "Date", "Banana", "Pine Apple", "Cucember",
//  "Gragon-Fruit", "Anar", "Leachie"];
//   echo array_shift($fruit);
//   echo array_pop($fruit);
//   unset($fruit[4]);
//   print_r($fruit);
//   echo $value;

// Create an array of 5 numbers and:
// print the smallest number
// print the largest number
echo "</br>";
echo "</br>";
echo "</br>";
// $numbers = [12, 35, 65, 75, 8];
// $small_num = $numbers[0];
// $large_num = $numbers[0];

// for ($i=0; $i < count($numbers); $i++) { 
//     if($numbers[$i] < $small_num){
//         $small_num = $numbers[$i];
//     }
//     if($numbers[$i] > $large_num){
//         $large_num = $numbers[$i];
//     }
// }
// echo "The smallest numer in Array is: $small_num </br>";
// echo "The largest number in Array is: $large_num </br>";

// $numbers = [62, 55, 65, 75, 8, 44, 78, 99,34,67,78,368];
// // $small_num = $numbers[0];
// $number_greater_50 = 0;
// for ($i=0; $i < count($numbers); $i++){
//     if($numbers[$i] > 50){
//        $number_greater_50 += 1;
//     }
// }
// echo "The total number in array is greater than 50: $number_greater_50 </br>";

// $ages = [25, 18, 32, 40, 29];
// // for ($i=0; $i < count($ages); $i++){
// //     $assending_results = sort($ages[$i]);
// //     $decending_results = rsort($ages[$i]);
// // }
//  sort($ages);
//  print_r($ages);
// echo "</br>";
//  rsort($ages);
//  print_r($ages);

// $ages = [25, 18, 35, 40, 29];
// $search_value = 78;

//     if(in_array($search_value, $ages)){
//         echo "$search_value Found in the array";
//     }
//     else {
//         echo "$search_value Not found";
//     }


// $ages = [25, 18, 35, 40, 29, 29, 50, 50, 55, 500, 55];
// $unique_array = [];

// for ($i = 0; $i < count($ages); $i++) { 
//     if (!in_array($ages[$i], $unique_array)) {
//         array_push($unique_array, $ages[$i]);
//     }
// }

// print_r($unique_array);

// Write a program to find the 2nd largest number in an array.

// $num = [10, 11, 12, 13, 14, 15, 9];
// $largest_num = $num[0];
// $second_largest_num = $num[0];
// for ($i=0; $i < count($num); $i++) { 
//     if($num[$i] > $largest_num){
//        $second_largest_num = $largest_num; 
//        $largest_num = $num[$i];
//     //    $second_largest_num = $num[$i];
//     }elseif ($num[$i] > $second_largest_num && $num[$i] < $largest_num) {
//        $second_largest_num = $num[$i];
//     }
// }
// echo $second_largest_num."</br>";

// Write a program to find the sum of only odd numbers in an array.
// $num = [10, 11, 12, 13, 14, 15, 16];
// $odd_num = [];
// for ($i=0; $i < count($num); $i++) { 
//     if($num[$i] % 2 != 0){
//         // $odd_num = $num[$i];
//         array_push($odd_num, $num[$i]);
//     }
// }
// print_r($odd_num);
// echo "</br>";
// for ($i=0; $i < count($odd_num); $i++) {
//     echo $odd_num[$i]."</br>";
// }

// $cart = ["milk", "bread", "eggs", "juice", "rice"];
// array_push($cart, "sugar");
// unset($cart[1]);
// $updated_cart = array_values($cart);
// for ($i=0; $i < count($updated_cart); $i++) { 
//     echo $updated_cart[$i]." </br>";
// }

// $marks = [88, 45, 76, 92, 33, 54, 69, 93, 10];
// $highest_mark = $marks[0];
// $lowest_mark = $marks[0];
// $passed_students = 0;
// $sum = 0;
// for ($i=0; $i < count($marks); $i++) { 
//     if($marks[$i] > $highest_mark){
//         $highest_mark = $marks[$i];
//     }
//     if($marks[$i] < $lowest_mark){
//         $lowest_mark = $marks[$i];
//     }
//     if($marks[$i] >= 50){
//         $passed_students += 1;
//     }
//     $sum += $marks[$i];
// }
// $average_marks = $sum / count($marks);

// echo $highest_mark;
// echo "</br>";
// echo $lowest_mark;
// echo "</br>";
// echo $passed_students;
// echo "</br>";
// echo $average_marks;

// $words = ["apple", "banana", "cat", "dog", "grape", "cup"];

// for ($i=0; $i < count($words); $i++) { 
//     if(strlen($words[$i]) > 3){
//         echo $words[$i] . "</br>";
//     }
// }


// $prices = [1200, 500, 3400, 800, 1500];
// $tax_price = [];
// for ($i=0; $i < count($prices); $i++){
//     $tax = $prices[$i]*0.15;
//      $tax_sum = $tax + $prices[$i];
//      $final_data = array_push($tax_price, $tax_sum);
// }
// echo "</br>";
// print_r($tax_price);


// $numbers = [5, 10, 15, 20, 25];
// $square = [];
// for ($i=0; $i < count($numbers); $i++) { 
//    $square[] = $numbers[$i]*$numbers[$i];
// }
// print_r($square);


// $names = ["Ali", "Ali", "Usman", "Sara", "Sara", "Sara"];
// $counts = array_count_values($names);
//     foreach ($counts as $value => $count) {
//         echo $value ." comes in ". " $count times.";
//         echo "</br>";
//     }


// $input = [1,2,3,4,5,6];
// $even_num = [];
// $odd_num = [];
// for ($i=0; $i < count($input); $i++) { 
//     if ($input[$i] % 2 == 0) {
//         $even_num[] = $input[$i];
//     }elseif($input[$i] % 2 != 0){
//         $odd_num[] = $input[$i];
//     }
// }
// for ($i=0; $i < count($even_num); $i++) { 
//     echo "These are Even Number: $even_num[$i] </br>";
// }
// for ($i=0; $i < count($odd_num); $i++) { 
//     echo "These are Odd Number: $odd_num[$i] </br>";
// }

$rand_num = [11, -34, 55, 901, 34, -12, 355, 50, 607];
$clean = [];
for ($i=0; $i < count($rand_num); $i++) { 
    if($rand_num[$i] >= 0 && $rand_num[$i] <= 100){
      $clean[] = $rand_num[$i];
    }
}
sort($clean);
print_r($clean);

?>