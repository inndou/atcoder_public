<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $imos = [];
    for ($j = 0; $j < $n; $j++) {
        [$x, $y] = fscanf(STDIN, "%d %d");
        if($x > 0) {
            $imos[strval($y / $x)] = -1;
        } else if($x < 0) {
            $imos[strval($y / $x)] = 1;
        } else if($x === 0) {
            if($y > 0) {
                $imos[strval(PHP_INT_MAX)] = -1;
            } else {
                $imos[strval(PHP_INT_MAX)] = 1;
            }
        }
    }

    ksort($imos);
    // TODO fix 分数どうする ok
    // TODO fix 0どうする ok

    $counts = array_count_values($imos);
    if(isset($counts[-1])) {
        $start = $counts[-1];
    } else {
        $start = 0;
    }
    if(isset($counts[1])) {
        $end = $counts[1];
    } else {
        $end = 0;
    }

    $value = $start;
    $value_max = $value;
    $value_min = $value;
    foreach ($imos as $key => $bin) {
        if($bin === 1) {
            $value++;
        } else {
            $value--;
        }

        $value_max = max($value_max, $value);
        $value_min = min($value_min, $value);
    }
//    print_r($imos);
    echo max($value_max, $n - $value_min) . PHP_EOL;
}







