<?php

[$a] = fscanf(STDIN, "%d");
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 前半部部分の切り出し
$len_tmp = strlen(strval($n));
if($len_tmp % 2 === 0) {
    $len = $len_tmp / 2 + 1;
} else {
    $len = intdiv($len_tmp + 1, 2);
}


$ans = 0;
$cnt = 0;
$max = substr($n, 0, $len);
//echo "len: $len" . PHP_EOL;
//echo "max: $max" . PHP_EOL;
for($i = 1; $i <= $max; $i++) {
    // 復元
    $candidates = [];
    $tmp = strrev($i);
    $candidates[] = intval($i . $tmp);
    $candidates[] = intval($i . substr($tmp, 1));
    foreach($candidates as $candidate) {
        $candidate_origin = $candidate;
        if($candidate > $n) {
            continue;
        }

        // $a進数へ
        $num = '';
        while ($candidate > 0) {
            $num = $candidate % $a . $num;
            $candidate = intdiv($candidate, $a);
        }
        if (strrev($num) === $num) {
            $cnt++;
            $ans = $ans + $candidate_origin;
        }
    }
}

echo $ans . PHP_EOL;
