<?php

//[$n] = fscanf(stdin, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$ss = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(stdin))) {
//	$as[] = explode(' ', $stdin);
//}


$sum = 0;
$ans = 0;
for($i = 0; $i < $n; $i++) {
    $s = $ss[$i];
    if($s === 1) {
        $sum++;
    } else {
        if($sum >= $k) {
            $ans++;
        }
        $sum = 0;
    }
}

if($sum >= $k) {
    $ans++;
}

echo $ans . PHP_EOL;
