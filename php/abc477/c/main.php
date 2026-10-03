<?php

[$q] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");

//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$text = ' '. substr($s, 0, strlen($t) - 1);
$imos = array_fill(0, strlen($s) + 1, 0);
for($i = 0; $i < strlen($s) - strlen($t) + 1; $i++) {
    $text = substr($text, 1, strlen($t)) . $s[$i + strlen($t) - 1];
    if($text === $t) {
        $imos[$i + 1]++;
//        $imos[$i + strlen($t)]--;
//        $imos[$i + 1]--;
    }
}

$cums = array_fill(0, strlen($s) + 1, 0);
for($i = 1; $i < strlen($s) + 1; $i++) {
    $cums[$i] = $cums[$i - 1] + $imos[$i];
}


for($i = 0; $i < $q; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
    $left = $cums[$l - 1];
    $right = $cums[$r - strlen($t) + 1];
    if($right - $left > 0) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}





















