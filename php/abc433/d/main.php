<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$digit_max = 11;

$dists = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    for($j = 0; $j < $digit_max; $j++) {
        $a_pad = str_pad($a, strlen($a) + $j, '0', STR_PAD_RIGHT);
        $rest = gmp_strval(gmp_mod($a_pad, $m));
        $dists[$j][$rest] = ($dists[$j][$rest] ?? 0) + 1;
    }
}
//print_r($dists);

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $a = $as[$i]; // 右に来る
    $target = $m - ($a % $m);
    if($target === $m) {
        $target = 0;
    }
    if(isset($dists[strlen($a)][$target])) {
        $ans += $dists[strlen($a)][$target];
    }
}
echo $ans . PHP_EOL;




// TODO 20260104 桁によっては結合時に20桁近くになる
