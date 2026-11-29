<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n, array_fill(0, 2, 0));

for($i = 1; $i < $n; $i++) {
    if($bs[$i - 1] % $m === 0) {
        if($as[$i] % $m === 0) {
            $dps[$i][0] = max($dps[$i - 1][1], $dps[$i][0]);
            $dps[$i][1] = max($dps[$i - 1][0], $dps[$i][1]);
        } else {
            $dps[$i][0] = max($dps[$i - 1][1] + 1, $dps[$i][0]);
            $dps[$i][1] = max($dps[$i - 1][0], $dps[$i][1]);
        }
    } else {
        if($as[$i] % $m === 0) {
            $dps[$i][0] = max($dps[$i - 1][1] + 1, $dps[$i][0]);
            $dps[$i][1] = max($dps[$i - 1][0], $dps[$i][1]);
        } else {
            $dps[$i][0] = max($dps[$i - 1][1] + 1, $dps[$i][0]);
            $dps[$i][1] = max($dps[$i - 1][0] + 1, $dps[$i][1]);
        }
    }
}

//print_r($dps);
echo min($dps[$n - 1][0], $dps[$n - 1][1]) . PHP_EOL;


//$ans = 0;
//for($i = 0; $i < $n - 1; $i++) {
//    $a_sum = $as[$i] + $as[$i + 1];
//    if($a_sum % $m === $bs[$i]) {
//
//    } else {
//        $value = ($a_sum - $bs[$i]) % $m;
//        $as[$i + 1] += $value;
//        if($value < 0) {
//            $value += $m;
//        }
//        $ans += $value;
//    }
//}
//echo $ans . PHP_EOL;


