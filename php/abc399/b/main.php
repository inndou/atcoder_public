<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


arsort($ps);

$value_pre = PHP_INT_MAX;
$count = 1;
$rank = 0;
$scores = [];
foreach ($ps as $pos => $value) {
    if($value_pre !== $value) {
        $rank = $count;
    }
    $value_pre = $value;
    $scores[$pos] = $rank;
    $count++;
}

ksort($scores);
echo implode(PHP_EOL, $scores) . PHP_EOL;