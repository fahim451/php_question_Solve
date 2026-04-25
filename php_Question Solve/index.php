
<!-- Find all prime numbers from 1 to 50 -->
<?php
echo "Find all prime numbers from 1 to 50: \n";

for ($i = 2; $i <= 50; $i++) {
    $isPrime = true;

    // Protiti shonkhya $i ke tar choto shonkhya diye bhag korar chesta
    for ($j = 2; $j <= sqrt($i); $j++) {
        if ($i % $j == 0) {
            $isPrime = false;
            break;
        }
    }

    // Jodi $isPrime true thake, mane eta ekta prime number
    if ($isPrime) {
        echo $i . " ";
    }
}
?>


<!-- Find frequency of each element in an array [1,2,2,3,4,4,4,5] -->

<?php

$elements = [1, 2, 2, 3, 4, 4, 4, 5];

$frequency = array_count_values($elements);


echo "উপাদানগুলোর ফ্রিকোয়েন্সি:\n";
print_r($frequency);

foreach ($frequency as $key => $value) {
    echo "উপাদান $key আছে $value বার।\n";
    break;
}
?>

<!-- Reverse words in a sentence (form input) -->

    <h2> Reverse Words in a Sentence</h2>
    <form method="post">
    <input type="text" name="sentence" placeholder="Write the Sentence.." required style="width: 300px; padding: 5px;">
    <button type="submit" name="submit"> Reverse</button>
    </form>
    <?php
    if (isset($_POST['submit'])){
        $input = $_POST['sentence'];
        $wordsArray = explode(" ", $input);
        $reverseArray = array_reverse($wordsArray);
        $output = implode (" ", $reverseArray);

        echo "<h3> Result:</h3>";
        echo "<p><strong>Original:</strong> $input</p>";
        echo "<p><strong>Reversed:</strong> $output</p>";
        
    }
    ?>
<!--  Find duplicate elements in an array [1,2,3,2,4,5,3,6] -->
  
<?php
    $numbers = [ 1, 2,2, 3, 4, 5, 3, 6];
    $counts = array_count_values($numbers);
    echo "Duplicatre Element: ";
    foreach ($counts as $numbers => $count){
        if ($count > 1){
            echo $numbers ." ,";
      
        }
       
    }
?>

<!-- Merge two arrays and remove duplicates [1,2,3,4]; [3,4,5,6] -->

<?php
    $array1 = [ 1, 2, 3, 4, 5];
    $array2 = [ 3, 4, 5, 6, 7 ];
    $merged = array_merge($array1, $array2);
    $result = array_unique($merged);
    print_r($result);

    $result = array_unique(array_merge($array1, $array2));
?>
<!-- Create a number pyramid using for loop -->
<?php
$rows = 5; // পিরামিডটি কত তলা বা রো (row) হবে

for ($i = 1; $i <= $rows; $i++) {
    // এই লুপটি প্রতিটি লাইনের নাম্বার প্রিন্ট করে
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    // প্রতিটি লাইন শেষ হলে নতুন লাইনে যাওয়ার জন্য
    echo "<br>";
}
?>

<!-- Find common elements in two arrays -->
<?php
$array1 = [1, 2, 3, 4, 5];
$array2 = [3, 4, 5, 6, 7];

// array_intersect 
$commonElements = array_intersect($array1, $array2);


echo "Common Element : ";
print_r($commonElements);
?>

<!-- Get the max value from an array [2,5,10,90,100] -->
<?php
$numbers = [ 2, 5, 10, 90, 100];
$maxValue = max($numbers);
echo "The Maximum Value is: " . $maxValue;
?>


<!-- Get the min + Odd value from an array [2,1,3,5,99,10] -->
<
<?php
$numbers = [ 2, 1, 3, 5, 99, 10];
$oddNumbers = array_filter($numbers, function($num){
    return $num % 2 !== 0; 
});
    if(!empty($oddNumbers)){
        $minOdd = min($oddNumbers);
        echo "The minimum odd value is: " . $minOdd;
    }else{
        echo "NO Odd Numbers found.";
    }
?>

<!-- Count words in a sentence using form -->
<h2> Word Count</h2>
<form method="post">
        <textarea name="sentence" rows="4" cols="50" placeholder="Write your sentence here..."></textarea><br><br>
        <input type="submit" name="submit" value="Count Words">
    </form>

    <?php
        if(isset($_POST ['submit'])){
            if (!empty($text)){
            $wordCount = str_word_count($text);
            echo ("<h3> Result:</h3>");
            echo "Total in the sentence you provide <b>" . $wordCount . "</b> There are words";
            }else{
                echo "<p style='color:red;'>Please write something! </p>";
            }
        }
    ?>
<!-- Check leap Year -->

<?php
$year = 2024;

if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
    echo $year . " is a Leap Year.";
} else {
    echo $year . " is not a Leap Year.";
  
}
?>


<!-- Find 2 unique pairs with given sum in array [1,2,3,4,5,6,7]; target = 8 -->
<?php
$numbers = [1, 2, 3, 4, 5, 6, 7];
$target = 8;
$pairs = [];

$count = count($numbers);

for ($i = 0; $i < $count; $i++) {
    for ($j = $i + 1; $j < $count; $j++) {
        // যদি দুটি সংখ্যার যোগফল টার্গেটের সমান হয়
        if ($numbers[$i] + $numbers[$j] == $target) {
            $pairs[] = [$numbers[$i], $numbers[$j]];
        }
    }
}

// ফলাফল দেখানো (প্রথম ২ টি ইউনিক জোড়া)
echo "Target sum $target এর জন্য ইউনিক জোড়াগুলো হলো:<br>";
foreach (array_slice($pairs, 0, 2) as $pair) {
    echo "($pair[0], $pair[1]) <br>";
}
?>







<!-- Display multiplication tables (1–500) but only even numbers in an HTML table -->

<h2>Multiplication Tables (Even Numbers 1-500)</h2>

<?php
// Loop cholbe 1 theke 500 porjonto
for ($i = 1; $i <= 500; $i++) {
    
    // Check korchi songkhyatu 'Even' (jor) kina
    if ($i % 2 == 0) {
        echo "<h3>Table of $i</h3>";
        echo "<table>";
        echo "<tr><th>Multiplier</th><th>Result</th></tr>";
        
        // 1 theke 10 porjonto namata hobe
        for ($j = 1; $j <= 10; $j++) {
            $result = $i * $j;
            echo "<tr>";
            echo "<td>$i x $j</td>";
            echo "<td>$result</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
}
?>