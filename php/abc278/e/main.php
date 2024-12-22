<?php

//[$n] = fscanf(STDIN, "%d");
[$H, $W, $n, $h, $w] = fscanf(STDIN, "%d %d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = explode(' ', $stdin);
}

$cums = array_fill(0, $H + 1, array_fill(0, $W + 1, []));
for($i = 1; $i <= $H; $i++) {
    for($j = 1; $j <= $W; $j++) {
        $tmp = $cums[$i][$j - 1];
        $tmp[$as[$i - 1][$j - 1]] ??= 0;
        $tmp[$as[$i - 1][$j - 1]]++;
        $cums[$i][$j] = $tmp;
    }
}

for($j = 1; $j <= $W; $j++) {
    for($i = 1; $i <= $H; $i++) {
        $tmp = $cums[$i - 1][$j];
        foreach($cums[$i][$j] as $key => $value) {
            $tmp[$key] ??= 0;
            $tmp[$key] += $value;
        }
        $cums[$i][$j] = $tmp;
    }
}

$max = count($cums[$H][$W]);
for($i = 0; $i <= $H - $h; $i++) {
    for ($j = 0; $j <= $W - $w; $j++) {
        $maxis = $cums[$H][$W];
        $left_ups = $cums[$i][$j];
        $left_down = $cums[$i + $h][$j];
        $right_up = $cums[$i][$j + $w];
        $right_downs = $cums[$i + $h][$j + $w];
        // 左 -
        foreach($left_down as $key => $value){
            $right_downs[$key] -= $value;
        }
        // 上 -
        foreach($right_up as $key => $value){
            $right_downs[$key] -= $value;
        }
        // 左上 +
        foreach($left_ups as $key => $value){
            $right_downs[$key] += $value;
        }
        // すべての計算
        foreach ($right_downs as $key => $value) {
            $maxis[$key] -= $value;
        }
        $ans = 0;
        foreach ($maxis as $key => $value) {
            if($value !== 0) {
                $ans++;
            }
        }
        echo $ans;
        if($j !== $W - $w) {
            echo ' ';
        }
    }
    echo PHP_EOL;
}
