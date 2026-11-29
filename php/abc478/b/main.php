<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $v] = fscanf(STDIN, "%d %d");
$ws = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        for($k = 0; $k < $n; $k++) {
            if($i == $j) continue;
            if($j == $k) continue;
            if($k == $i) continue;
            if($i + $j + $k + 3 > $v) continue;
            $ans = max($ws[$i] + $ws[$j] + $ws[$k], $ans);
        }
    }
}
echo $ans . PHP_EOL;
