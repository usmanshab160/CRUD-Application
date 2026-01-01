<?php

// Write a program to calculate and print the factorial of a number using a for loop.
// The factorial of a number is the product of all integers up to and including that
//  number, so the factorial of 4 is 4*3*2*1= 24. PHP programming course

// Set the value of n to 6
$n = 2;

// Initialize variable x to store the factorial value
$x = 1;

// Loop to calculate the factorial of n
for($i = 1; $i <= $n - 1; $i++)
{
    // Calculate factorial iteratively
    $x =$x * ($i + 1); 
    echo "The factorial of  $n = $x";
}

// Print the factorial of n
// echo "The factorial of  $n = $x";




?>