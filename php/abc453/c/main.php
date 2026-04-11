<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = [0 => 0];
for($i = 1; $i <= $n; $i++) {
    $l = $ls[$i - 1];
    $dp_length = count($dps);
    $dp_nexts = [];
    foreach ($dps as $value => $cnt) {
        // 前
        if($value < 0 && 0 <= $value + $l) {
            if(isset($dp_nexts[$value + $l]) === true) {
                $dp_nexts[$value + $l] = max($dp_nexts[$value + $l], $cnt + 1);
            } else {
                $dp_nexts[$value + $l] = $cnt + 1;
            }
        } else {
            if(isset($dp_nexts[$value + $l]) === true) {
                $dp_nexts[$value + $l] = max($dp_nexts[$value + $l], $cnt);
            } else {
                $dp_nexts[$value + $l] = $cnt;
            }
        }
        // 後ろ
        if($value - $l < 0 && 0 <= $value) {
            if(isset($dp_nexts[$value - $l]) === true) {
                $dp_nexts[$value - $l] = max($dp_nexts[$value - $l], $cnt + 1);
            } else {
                $dp_nexts[$value - $l] = $cnt + 1;
            }
        } else {
            if(isset($dp_nexts[$value - $l]) === true) {
                $dp_nexts[$value - $l] = max($dp_nexts[$value - $l], $cnt);
            } else {
                $dp_nexts[$value - $l] = $cnt;
            }
        }
    }
    $dps = $dp_nexts;
}

echo max($dps) . PHP_EOL;
//print_r($dps);


