<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

if($k % 2 == 0) { // 偶数の場合、選択の余地なし
    $ans = 0;
    for($i = 0; $i < $k; $i += 2) {
        $ans += abs($as[$i] - $as[$i+1]);
    }
} else { // 奇数の場合、選択の余地あり
    $ans = PHP_INT_MAX;
    for($i = 0; $i < $k; $i += 2) {
        $ans_tmp = 0;
        for($j = 0; $j < $k - 1; $j += 2) { // TODO あっているが、LTEの可能性あり
            if($i === $j) {
                $j--;
                continue;
            }
            $ans_tmp += abs($as[$j] - $as[$j+1]);
        }
        $ans = min($ans, $ans_tmp);
    }
}

echo $ans . PHP_EOL;

