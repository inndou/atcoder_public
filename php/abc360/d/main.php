<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$end_poss = [];
for($i = 0; $i < $n; $i++) {
    $direction = $s[$i];
    if($direction == '1') {
        $end_poss[$i] = $xs[$i] + $t + 0.01;
    } else {
        $end_poss[$i] = $xs[$i] - $t - 0.01;
    }
}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    for($j = $i + 1; $j < $n; $j++) {
        if($end_poss[$j] < $end_poss[$i]) {
            [$end_poss[$j], $end_poss[$i]] = [$end_poss[$i], $end_poss[$j]];
            $ans++;
        }
    }
}
echo $ans . PHP_EOL;
