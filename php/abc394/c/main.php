<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$char_after = $s[strlen($s) - 1];
$ans = '';
for($i = strlen($s) - 2; $i >= 0; $i--) { // 左から右
    $char_before = $s[$i];
    if($char_before . $char_after === 'WA') {
        $char_before = 'A';
        $char_after = 'C';
    }
    $ans .= $char_after;
    $char_after = $char_before;
}
$ans .= $char_after;

echo strrev($ans) . PHP_EOL;