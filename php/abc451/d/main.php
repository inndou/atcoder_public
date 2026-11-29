<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 10 ** 9; // TODO 30
$values = [];
$value = 1;
while($value <= $max) {
    $values[] = $value;
    $value = $value * 2;
}

$j_max = count($values);
$dp_nexts = [];
foreach($values as $value) {
    $dp_nexts[$value] = strlen($value);
}
for($i = 1; $i < 9; $i++) {
    $dps = $dp_nexts;
    for($j = 0; $j < $j_max; $j++) {
        $value_cur = $values[$j];
        $value_cur_len = strlen($value_cur);
        foreach ($dps as $value_pre => $value_pre_len) {
            $suffix = $value_cur * (10 ** $value_pre_len) + $value_pre;
            if($suffix <= $max) {
                $dp_nexts[$suffix] = $value_cur_len + $value_pre_len;
            }
            $prefix = $value_pre * (10 ** $value_cur_len) + $value_cur;
            if($prefix <= $max) {
                $dp_nexts[$prefix] = $value_cur_len + $value_pre_len;
            }
        }
    }
}

ksort($dp_nexts);
$i = 0;
foreach ($dp_nexts as $value => $_) {
    $i++;
    if($i === $n) {
        echo $value . PHP_EOL;
    }
}


