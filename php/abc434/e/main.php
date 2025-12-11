<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// TODO セグ木の場合、配列オーバー

$imos = [];
for($i = 0; $i < $q; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
    $l--; $r--;
    $imos[$l] ??= 0;
    $imos[$l]++;
    $imos[$r + 1] ??= 0;
    $imos[$r + 1]--;
}

ksort($imos);
$pos_pre = 0;
$value_sum = 0;
$black_pos_cnt = 0;
foreach($imos as $pos_cur => $value) {
    $pos_cnt = $pos_cur - $pos_pre;
    if($value_sum !== 0) {
        $black_pos_cnt += $pos_cnt;
    }
    $value_sum += $value;
    $pos_pre = $pos_cur;
}

$pos_cnt = $n - $pos_pre;
if($value_sum !== 0) {
    $black_pos_cnt += $pos_cnt;
}

echo $n - $black_pos_cnt . PHP_EOL;
