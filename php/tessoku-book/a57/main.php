<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$level = 30;
$dp = array_fill(0, $level, array_fill(0, $n, -1));
for($i = 0; $i < $n; $i++) {
    $dp[0][$i] = $as[$i] - 1;
}

for($i = 1; $i <= $level; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
    }
}

while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = explode(' ', $stdin);
    $place_cur = $x - 1;
    for($i = 0; $i <= $level; $i++) {
        // $y 日
        if((($y >> $i) & 1) == 1) {
            $place_cur = $dp[$i][$place_cur];
        }
    }
    echo $place_cur + 1 . PHP_EOL;
}



