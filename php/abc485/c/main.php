<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$max = 10 ** 12;
$forwards = array_fill(0, $n, $max);
$c_pre = $cs[0];
$cnt = $max;
for($i = 1; $i < $n; $i++) {
    $c_cur = $cs[$i];
    if($c_cur !== $c_pre) {
        $cnt = 1;
    } else {
        $cnt++;
    }
    $forwards[$i] = $cnt;
    $c_pre = $c_cur;
}
//print_r($forwards);

$backwords = array_fill(0, $n, $max);
$c_pre = $cs[$n - 1];
$cnt = $max;
for($i = $n - 2; $i >= 0; $i--) {
    $c_cur = $cs[$i];
    if($c_cur !== $c_pre) {
        $cnt = 1;
    } else {
        $cnt++;
    }
    $backwords[$i] = $cnt;
    $c_pre = $c_cur;
}

//print_r($backwords);

$anss = [];
for($i = 0; $i < $n; $i++) {
    $anss[] = min($forwards[$i], $backwords[$i]);
}
echo implode(' ', $anss) . PHP_EOL;












