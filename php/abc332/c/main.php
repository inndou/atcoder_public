<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$logo_t_shirt_cnt = 0;
$dinner_cnt = 0;
$ans = PHP_INT_MIN;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '0') {
        $ans = max($ans, max(0, $logo_t_shirt_cnt - min($dinner_cnt, $m)));
        $logo_t_shirt_cnt = 0;
        $dinner_cnt = 0;
    } elseif($s[$i] === '1') {
        $logo_t_shirt_cnt++;
        $dinner_cnt++;
    } elseif($s[$i] === '2') {
        $logo_t_shirt_cnt++;
    }
}

$ans = max($ans, max(0, $logo_t_shirt_cnt - min($dinner_cnt, $m)));

echo $ans . PHP_EOL;


// TODO 20250903 意外と何度もwaとなった
