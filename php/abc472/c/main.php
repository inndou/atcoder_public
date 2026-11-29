<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$sum = 0;
$a_eats = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    $a_cur = $as[$i];
    $a_pre = 0;
    if(isset($a_eats[$i - $m])) {
        $a_pre = $a_eats[$i - $m];
    }
    $sum -= $a_pre;
    if($sum + $a_cur <= $k) {
        $sum += $a_cur;
        $a_eats[$i] = $a_cur;
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}




