<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = $s;
if($s[strlen($s) - 1] === 'e') {
    $ans .= 'r';
} else {
    $ans .= 'er';
}
echo $ans . PHP_EOL;
