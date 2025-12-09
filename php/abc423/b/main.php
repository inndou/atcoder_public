<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$l = 1;
for($i = 0; $i < $n; $i++) {
    if($ls[$i] === 0) {
        $l++;
    } else {
        break;
    }
}

$r = 1;
for($i = $n - 1; $i >= 0; $i--) {
    if($ls[$i] === 0) {
        $r++;
    } else {
        break;
    }
}

//echo "l: $l, r: $r" . PHP_EOL;


$minus = min($n + 1, $l + $r);
$ans = $n + 1 - $minus;
echo $ans . PHP_EOL;

