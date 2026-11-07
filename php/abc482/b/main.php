<?php

//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
for($i = 0; $i < 5; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $ss[] = $s;
}

$dot_min = 5;
for($i = 0; $i < 5; $i++) {
    $dot = 0;
    for($j = 0; $j < 5; $j++) {
        if($ss[$i][$j] === '.') {
            $dot++;
        }
    }
    $dot_min = min($dot_min, $dot);
}

for($i = 0; $i < 5; $i++) {
    $dot = 0;
    for($j = 0; $j < 5; $j++) {
        if($ss[$j][$i] === '.') {
            $dot++;
        }
    }
    $dot_min = min($dot_min, $dot);
}

$dot = 0;
for($i = 0; $i < 5; $i++) {
    if($ss[$i][$i] === '.') {
        $dot++;
    }
}
$dot_min = min($dot_min, $dot);
//echo $dot_min . PHP_EOL;
$dot = 0;
for($i = 0; $i < 5; $i++) {
    if($ss[$i][4 - $i] === '.') {
        $dot++;
    }
}
$dot_min = min($dot_min, $dot);

echo $dot_min . PHP_EOL;