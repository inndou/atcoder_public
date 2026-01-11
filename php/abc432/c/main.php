<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x, $y] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

$a_min = min($as);

$weight = $a_min * $y;


$y_num_sum = 0;
for($i = 0; $i < $n; $i++) {
    $x_num = intdiv(($weight - $as[$i] * $y), ($x - $y));
    if($x_num * ($x - $y) !== $weight - $as[$i] * $y) {
        echo -1 . PHP_EOL;
        exit;
    }
    $y_num = $as[$i] - $x_num;
    $y_num_sum += $y_num;
    if($y_num < 0 || $x_num < 0) {
        echo -1 . PHP_EOL;
        exit;
    }
}
echo $y_num_sum . PHP_EOL;




// 大きな飴の倍数で二分探索

// TODO 20260111 とりあえず全部大を配る
//   → 大を小にしていく(重さの和は-(Y - X))
//     → 区間にかぶりがあるかどうか
//   → Aが最小のものについては大を小にしない方がいい(それ以上移しても損をするだけである)





