<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x, $y] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$lcm = gmp_intval(gmp_lcm($x, $y)); // 最小公倍数
//echo $lcm . PHP_EOL;
//
//$x_gap = intdiv($lcm, $x);
//$y_gap = intdiv($lcm, $y);

for ($sum = 0; $sum < 100; $sum++) {
    $has_ans = true;
    for($i = 0; $i < $n; $i++) {
        $a = $as[$i];
        $x_cnt_max = intdiv($a, $x);
        $y_cnt_max = PHP_INT_MIN;
        for($x_cnt = 0; $x_cnt < $x_cnt_max; $x_cnt++) {
            $y_cnt = $a - $x_cnt;
            if ($sum % $y_cnt == 0) {
                $y_cnt_max = max($y_cnt_max, $y_cnt);
            }
        }
        if($y_cnt_max === PHP_INT_MIN) {
            $has_ans = false;
        }
    }

}



// 大きな飴の倍数で二分探索





