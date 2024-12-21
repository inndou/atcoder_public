<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $c] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($a == $b + $c || $b == $a + $c || $c == $a + $b | ($a == $b && $b == $c)) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}