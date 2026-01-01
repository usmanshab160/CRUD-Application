<?php
$i = 1;
 $c = 1;


for($i = 1; $i<=3; $i++){
    echo "<br>";
    for($c = 1; $c<=3; $c++){
        echo "(" . $i . "," . $c . ")";   // (1,1)(1,2)(1,3)
    }
    //  $c = $c - 3;
}

echo "<br>".$i.$c;

// 2 , 4


//          Just Practice

// $i = 1;
// $c = 1;
// $d = 1;
// $e = 1;
// $f = 1;
// $g = 1;
// for($i; $i<2; $i++){
//     for($c; $c<=3; $c++){
//         echo "(" . $i . "," . $c . ")";
//     }
//     echo "<br>";
//     for($d; $d<2; $d++){
//        for($e; $e<=3; $e++){
//         echo "(" . $d + 1 . "," . $e . ")";
//     } 
//     }
//     // 
//     echo "<br>";
//      for($f; $f<2; $f++){
//        for($g; $g<=3; $g++){
//         echo "(" . $f + 2 . "," . $g . ")";
//     } 
//     }
// }
// echo "<br>";
// echo "<br>";
// echo "<br>";
// $t = 1;
// $a=15;
// for($t; $t<=10; $t++){
//     echo $a." "."x"." ".$t." "."="." ".$a*$t;
//     echo "<br>";
    // $t++;
    // $a++;
// }
// echo "<br>";
echo "<br>";
echo "<br>";
// Question 1

$p = 1;
for ($p; $p<=10; $p++){
    echo $p."<br>";
}
echo "<br>";
echo "<br>";
echo "<br>";

// Question 2
$np = 10;
for ($np; $np>=1; $np--){
    echo $np."<br>";
}
echo "<br>";
echo "<br>";
echo "<br>";


// Question 3
$on= 1;
for($on; $on<=20; $on++){
   $d= $on;
   echo $d;
      $on++;
   echo "<br>";
}
echo "<br>";
echo "<br>";
// Question 4

$en = 1;
for ($en; $en<=20; $en++){
    $en++;
    echo $en;
    echo "<br>";
}

//    Question 5

// $sum= 1;

// for($sum; $sum<=50; $sum++){
// //    echo $sum;
//     echo "Current number:". $sum + $sum;
//     echo "<br>";
// }


// $sum = 0; // Initialize sum

// for ($i = 1; $i <= 50; $i++) {
//     $sum = $sum + $i; // Add current number to sum
// }

// echo "The sum of numbers from 1 to 50 is: " . $sum;


// Question no 6
    echo "<br>";
    echo "<br>";


for ($np=1; $np>=1; $np--)
// $i=1;
for($i=1; $i<=5; $i++){
    for($c=1; $c<=$i; $c++){
        echo "*";
    }
    echo "<br>";
}
//    echo "<br>";
    // echo "<br>";
// Question no 7
// for ($np; $np>=1; $np--)
// for ($row; $row>=5; $row++)
$row = 5;
for ($row; $row>=1; $row--){
    for($star=1; $star<=$row; $star++){
        echo "*";
    }
    echo "<br>";
}

// problem no 8
echo "<br>";
echo "<br>";
echo "<br>";
// $i=1;
// for($i; $i<=10; $i++){
//     for($st=1; $st<=$i; $st++){
//         for($sb=5; $sb<=$st; $sb--){
//             echo "*";
//         }
//     }
    // echo "*";
    echo "<br>";
// }
//  if($en/2==0){
//         echo "==>THis is even number";
//     }
//     else{
//         echo "======-------========------->THis is not even number";
//     }
?>