<?php

//[$m] = fscanf(STDIN, "%d");
[$l, $r] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 中央部のみ前後空いてok
$anss = [];
$dimension = 61;
recurse($l, $r, $dimension, 'left'); // 左


function recurse(int $left, int $right, int $dimension, string $dir) {
    global $ans_set;
    // 再帰完了条件
    if($dimension < 0) {
        return;
    }
    if($right - $left <= 0) {
        return;
    }

    $length = 2 ** $dimension;

    if($left > 0) {
        $tmp = intdiv($left - 1, $length);
    } else {
        $tmp = -1;
    }
    if(intdiv($right, $length) - $tmp >= 2) { // 長さ十分
        $middle_start = (intdiv($left + $length - 1, $length)) * $length; // 切り上げ
        $middle_end = (intdiv($right, $length)) * $length; // 切り下げ
        recurse($left, $middle_start, $dimension - 1, 'left'); // 左
        for($i = $middle_start; $i < $middle_end; $i+=$length) { // 中央
            $ans_set[] = [$i, $i + $length];
        }
        recurse($middle_end, $right, $dimension - 1, 'right'); // 右
    } else {
        recurse($left, $right, $dimension - 1, 'left'); // そのまま
    }
}

sort($anss);
echo count($anss) . PHP_EOL;
foreach($anss as $ans_values) {
    echo implode(' ', $ans_values) . PHP_EOL;
}




// TODO 20251009 2の次数が多い方からの貪欲(2個まで複数並ぶことがある)・切り上げ・0を挟んだ切り下げなど細かい処理が多い