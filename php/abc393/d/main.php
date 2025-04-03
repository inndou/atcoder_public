<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$one_number = 0;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '1') {
        $one_number++;
    }
}

if($one_number % 2 === 0) {
    $middle_one_number = intdiv($one_number, 2);
} else {
    $middle_one_number = intdiv($one_number, 2) + 1;
}
$one_number_count = 0;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '1') {
        $one_number_count++;
    }
    if($one_number_count === $middle_one_number) {
        break;
    }
}
$middle_position = $i;

$j = 0;
$k = $n - 1;
$ans_left = 0; // 分かりやすくするために区別
$ans_right = 0;
for($level = 0; $level < $n; $level++) {
    while ($j < $middle_position + 1  && $s[$j] !== '1') { // 中央を含む
        $ans_left += $level; // $iが増えるごとに1増える
        $j++;
    }
    $j++;

    while ($middle_position < $k && $s[$k] !== '1') {
        $ans_right += $level; // $iが増えるごとに1増える
        $k--;
    }
    $k--;
}
echo $ans_left + $ans_right . PHP_EOL;














