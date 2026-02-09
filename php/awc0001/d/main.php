<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n + 1, array_fill(0, $m + 1, PHP_INT_MIN));
$dps[0][0] = 0;
for($i = 1; $i < $n + 1; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    for($j = 0; $j <= $m; $j++) { // 滞在費
        for($l = 1; $l <= $k; $l++) { // ジャンプ
            if($i - $l < 0) {
                continue;
            }
//            $dps[$i][$j] = max($dps[$i][$j], $dps[$i - $l][$j]);
            if($j - $b < 0) {
                continue;
            }
            $dps[$i][$j] = max($dps[$i][$j], $dps[$i - $l][$j - $b] + $a);
        }
    }
}

//$ans = PHP_INT_MIN;
//for($i = $n - $k; $i <= $n; $i++) {
//    $ans = max($ans, $dps[$n][$i]);
//}

//echo max($dps[$n]) . PHP_EOL;
$ans = PHP_INT_MIN;
for($i = $n - $k; $i <= $n; $i++) {
    for($j = 0; $j <= $m; $j++) { // 滞在費
        $ans = max($ans, $dps[$i][$j]);
    }
}
echo $ans . PHP_EOL;

