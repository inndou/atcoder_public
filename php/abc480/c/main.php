<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $t] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$imos = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $imos[$a] ??= 0;
    $imos[$a]++;
    $imos[$a + $k] ??= 0;
    $imos[$a + $k]--;
}

ksort($imos);

$time_pre = 0;
$value_pre = 0;
$rests = [];
foreach ($imos as $time_cur => $value_cur) {
    if($value_pre === 0) {
        if($time_cur < $t) {
            $rests[] = $time_cur - $time_pre;
        } else {
            $rests[] = $t - $time_pre;
            break;
        }
    }
    $value_pre += $value_cur;
    $time_pre = $time_cur;
}

if($value_pre === 0 && $time_cur < $t) {
    $rests[] = $t - $time_pre;
}

//print_r($rests);

$ans = 0;
foreach ($rests as $rest) {
    $ans += intdiv($rest  + $k - 1, $k);
}
echo $ans . PHP_EOL;





