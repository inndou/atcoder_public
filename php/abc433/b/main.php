<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $n; $i++) {
    $ans = 0;
    for($j = 0; $j < $i; $j++) {
        if($as[$i] < $as[$j]) {
            $ans = $j + 1;
        }
    }
    if($ans === 0) {
        echo '-1' . PHP_EOL;
    } else {
        echo $ans . PHP_EOL;
    }
}

