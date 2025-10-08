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
$dimension = 3;
recurse($l, $r, $dimension, 'left'); // 左
var_dump($anss);


function recurse(int $left, int $right, int $dimension, string $dir) {
    global $anss;
    // 再帰完了条件
    if($dimension < 0) {
        return;
    }
    if($right - $left <= 0) {
        return;
    }

    $length = 2 ** $dimension;
    if(intdiv($right, $length) - intdiv($left, $length) >= 2) { // 長さ十分
        $middle_start = (intdiv($left, $length) + 1) * $length;
        $middle_end = (intdiv($right, $length)) * $length;
        recurse($left, $middle_start, $dimension - 1, 'left'); // 左
        for($i = $middle_start; $i < $middle_end; $i+=$length) { // 中央
            $anss[] = [$i, $i + $length - 1];
        }
        recurse($middle_end, $right, $dimension - 1, 'right'); // 右
    } else {
        recurse($left, $right, $dimension - 1, 'left'); // そのまま
    }
}



// TODO 2の次数が多い方からの貪欲
// TODO 2個並ぶことある？(2個まで並ぶことがある)