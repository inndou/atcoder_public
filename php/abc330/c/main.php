<?php

[$d] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$max = pow(10, 6) * 2;
//$max = 10;

$ys = [];
for($i = 0; $i <= $max; $i++){
    $ys[] = $i * $i;
}

$ans = PHP_INT_MAX;
for($i = 0; $i <= $max; $i++){
    $ok = -1;
    $ng = $max;
    while ($ng - $ok > 1) {
        $mid = intdiv($ng + $ok, 2);
        if ($i * $i + $ys[$mid] < $d) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    if(isset($ys[$ok]) && isset($ys[$ok + 1])) {
        $ans =  min($ans, abs($i * $i + $ys[$ok] - $d), abs($i * $i + $ys[$ok + 1] - $d));
    } else if(isset($ys[$ok + 1])) {
        $ans =  min($ans, abs($i * $i + $ys[$ok + 1] - $d));
    } else if(isset($ys[$ok])) {
        $ans =  min($ans, abs($i * $i + $ys[$ok] - $d));
    } else {
        $ans =  min($ans, abs($i * $i + $ys[$ok + 1] - $d));
    }
}
echo $ans . PHP_EOL;
