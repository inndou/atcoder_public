<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$j = 0; // 上
$ans = 0;
$selecteds = array_fill(0, $n, false);
for($i = 0; $i < $n; $i++) { // 下
    if($selecteds[$i] === true) {
        continue;
    }
    while($j < $i && $selecteds[$j] === true) {
        $j++;
    }

    if($as[$j] * 2 > $as[$i]) {
        $has_answer = false;
    } else {
        $has_answer = true;
    }
    if($has_answer === true) {
        $selecteds[$i] = true;
        $selecteds[$j] = true;
        $j++;
        $ans++;
    }
}

echo $ans . PHP_EOL;


