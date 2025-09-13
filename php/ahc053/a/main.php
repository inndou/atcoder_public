<?php

/**
 * $n = 500
 * $m = 50
 *
 */
[$n, $m, $l, $u] = fscanf(STDIN, "%d %d %d %d");

// --------------------- $as -----------------------------
// $a は $u 以下
// $u を一度投げる
$as = array_fill(0, $n, 0);
for($i = 0; $i < $m; ++$i) {
    $as[$i + 450] = $l;
}

$rest = pow(10, 14) + pow(10, 13);

for($i = 0; $i < $m * 9; ++$i) { // のこり9個ずつ
    $as[$i] = intval($rest / 9 / 50);
}


//$as = [];
//// $asの作成
//for($i = 0; $i < $m; $i++){
//    $as = array_merge(
//        $as,
//        array_fill(
//            0,
//            10,
//            pow(10, 14) - 2 * pow(10, 11) + 8 * pow(10, 9) * $i,
//        )
//    );
//}
//for($i = 0; $i < $n; $i++) {
//    $as[] = intval((($u - $l) / 2 + $l) / 10);
//}
echo implode(' ', $as) . PHP_EOL;

$stdin = trim(fgets(STDIN));
$bs = array_map('intval', explode(' ', $stdin));

//for($i = 0; $i < $m; ++$i) {
//    $bs[$i] -= $l;
//}
// --------------------- $anss -----------------------------
// $bs から下限を引く
$anss = array_fill(0, $n, 0);
for($i = 0; $i < $m; ++$i) {
    $anss[450 + $i] = $i + 1;
    $bs[$i] -= $l;
}

$i = 0;
$j = 0; // 尺取り法
while(true) {
    while($j < $m * 9 && abs($bs[$j]) > abs($bs[$j] -  $as[$i])) {
        $anss[$i] = $j + 1;
        $bs[$j] -= $as[$i];
        $i++;
        if($i >= 450) break 2;
    }

    $j++;
    if($j >= 50) break;
}


//$anss = [];
//for($i = 0; $i < $n; $i++) {
//    $anss[] = intdiv($i, 10) + 1;
//}
echo implode(' ', $anss) . PHP_EOL;



















