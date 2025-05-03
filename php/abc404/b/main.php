<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//while ($stdin = trim(fgets(STDIN))) {
$ss = [];
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	$ss[] = str_split($stdin);
}

$ts = [];
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
    $ts[] = str_split($stdin);
}

$ss_origins = $ss;

$ans = PHP_INT_MAX;
for($rotate = 0; $rotate < 4; $rotate++) {
    $change = 0;
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            if ($ss[$i][$j] != $ts[$i][$j]) {
                $change++;
            }
        }
    }
    $ss = rotate90($ss);

    if($rotate === 0) {
        $ans = min($ans, $change);
    } elseif ($rotate === 1) {
        $ans = min($ans, $change + 1);
    } elseif ($rotate === 2) {
        $ans = min($ans, $change + 2);
    } elseif ($rotate === 3) {
        $ans = min($ans, $change + 3);
    }
}
echo $ans . PHP_EOL;

// 右90回転
function rotate90($array) {
    for($i = 0; $i < count($array); $i++) {
        for($j = 0; $j < count($array[$i]); $j++) {
            $result[$j][count($array) - 1 - $i] = $array[$i][$j];
        }
    }
    return $result;
}

