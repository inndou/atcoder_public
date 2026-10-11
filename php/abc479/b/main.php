<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");

//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$char_pre = '';
$max = 1;
$ans = 0;
$has_rain = false;
for($i = 0; $i < $n; $i++) {
    $char_cur = $s[$i];
    if($char_cur === 'R') {
        $has_rain = true;
    }
    if($char_pre === $char_cur && $char_cur === 'R') {
        $max++;
    } else {
        $max = 1;
    }
    $ans = max($ans, $max);
    $char_pre = $char_cur;
}
if($has_rain === true) {
    echo $ans . PHP_EOL;
} else {
    echo 0 . PHP_EOL;
}