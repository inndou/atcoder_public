<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
$ss = str_split(trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$end = 0;
$b_cnt = 0;
$ans = 0;
$a_cnt = 0;
$a_cnt_total = 0;
for($start = 0; $start < $n; $start++) {
    while($end < $n && $b_cnt < $b) {
        $end++;
        if($ss[$end - 1] === 'b') {
            $b_cnt++;
        } else {
            $a_cnt++;
        }
    }
    // TODO queueで抜かす
    // $b ++ となっている
    if($a_cnt >= $a) {
        $ans += $end - $start;
    }

    if($end - $start > 0) { // 半開区間あり
        if($ss[$start] === 'b') {
            $b_cnt--;
        } else {
            $a_cnt--;
        }
    } else {
        // 半開区間なし(開始と完了が同じ場合は完了を進める)
        $end++;
    }
}

echo $ans . PHP_EOL;


