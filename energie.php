<?php
// Generate random number between 0 and 100
$randomNumber = rand(0, 100);

// Define text arrays
$textsBelow20 = ['0-20 Text 1', '0-20 Text 2', '0-20 Text 3'];
$textsBelow40 = ['20-40 Text 1', '20-40 Text 2', '20-40 Text 3'];
$textsBelow60 = ['40-60 Text 1', '40-60 Text 2', '40-60 Text 3'];
$textsBelow80 = ['60-80 Text 1', '60-80 Text 2', '60-80 Text 3'];
$textsBelow100 = ['80-100 Text 1', '80-100 Text 2', '80-100 Text 3'];
$texts100 = ['100 Text 1', '100 Text 2', '100 Text 3'];

// Select text based on random number
if ($randomNumber <= 20) {
    $textToAdd = $textsBelow20[array_rand($textsBelow20)];
} elseif ($randomNumber <= 40) {
    $textToAdd = $textsBelow40[array_rand($textsBelow40)];
} elseif ($randomNumber <= 60) {
    $textToAdd = $textsBelow60[array_rand($textsBelow60)];
} elseif ($randomNumber <= 80) {
    $textToAdd = $textsBelow80[array_rand($textsBelow80)];
} elseif ($randomNumber < 100) {
    $textToAdd = $textsBelow100[array_rand($textsBelow100)];
} else { // $randomNumber == 100
    $textToAdd = $texts100[array_rand($texts100)];
}

// Create output string
$output = 'Du hast heute ' . $randomNumber . '% Energie. ' . $textToAdd;

// Set proper header for plain text
header('Content-Type: text/plain; charset=utf-8');

// Output just the text (no HTML)
echo $output;
?>