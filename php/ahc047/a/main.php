<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $l] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$sps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$s, $p] = explode(' ', $stdin);
    $sps[] = [$s, $p];
}

usort($sps, function ($a, $b) {
    return $b[1] <=> $a[1];
});

$target = '';
for($i = 0; $i < $n; $i++) {
    if(strlen($sps[$i][0]) <= 12) {
        $target = $sps[$i][0];
        break;
    }
}
$targets = array_column($sps, 0);

// dffbfafddbc
//$maps = initalizeByHighScore($target);

$maps = initializeByChainProbability($targets);

function initializeByChainProbability(array $targets): array {
    global $m;
    $batch_size = 1;
    $char_kind_num = 6;
    $char_chains = [];
    $base_percentage = 2;
    $switch = 50;


    $char_nums_0 = [
        'a' => 0,
        'b' => 1,
        'c' => 2,
        'd' => 3,
        'e' => 4,
        'f' => 5,
    ];
    $char_nums_1 = [
        'a' => 6,
        'b' => 7,
        'c' => 8,
        'd' => 9,
        'e' => 10,
        'f' => 11,
    ];

    $maps = [];
    for($i = 0; $i < 2; $i++) { // 2回のループ
        if($i === 0) {
            $char_nums = $char_nums_0;
        } else {
            $char_nums = $char_nums_1;
        }

        for ($j = $i * $batch_size; $j < $batch_size * ($i + 1); $j++) { // 取得する$targets毎のループ
            $target = $targets[$j];
            $char_pre = substr($target, 0, 1);
            for ($k = 1; $k < strlen($target); $k++) {
                $char_cur = substr($target, $k, 1);
                $char_chains[$char_pre][$char_cur] = 0;
                $char_pre = $char_cur;
            }
        }

        ksort($char_chains);
        $char_chain_probability_candidates = $char_chains;
        $j = 0;
        foreach ($char_chain_probability_candidates as $char_pre => $values) {
            $char_cur_count = count($values);
            $probabilities = calcEvenProbability($char_cur_count, (12 - $char_cur_count) * $base_percentage, $switch, $i, $j);
            $k = 0;
            foreach ($values as $char_cur => $value) {
                $char_chain_probability_candidates[$char_pre][$char_cur] = $probabilities[$k];
                $k++;
            }

            $j++;
        }

        $num_chars = array_flip($char_nums);
        for ($j = $i * $char_kind_num; $j < $char_kind_num * ($i + 1); $j++) {
            $arr = array_fill(0, $m, $base_percentage);
            if($j === $char_kind_num * ($i + 1) - 1) {
                $arr[($j + 1) % 12] += $switch;
            }
            $maps[] = [$num_chars[$j], $arr];
        }

        foreach ($char_chain_probability_candidates as $char_pre => $values) {
            $char_pre_num = $char_nums[$char_pre];
            foreach ($values as $char_cur => $value) {
                $char_cur_num = $char_nums[$char_cur];
                $maps[$char_pre_num][1][$char_cur_num] = $value;
            }
        }
    }

    // 空の行を100%次の行に移動
    for($i = 0; $i < 12; $i++) {
        [$char, $values] = $maps[$i];
        $sumAll = 0;
        for($j = 0; $j < 12; $j++) {
            $sumAll += $values[$j];
        }

        if($sumAll !== 100) {
            $sum = 0;
            for($j = 0; $j < 12; $j++) {
                if($j === ($i + 1) % 12 ) continue;
                $sum += $values[$j];
            }
            $values[($i + 1) % 12] = 100 - $sum;
            $maps[$i][1] = $values;
        }
    }

    return $maps;
}


outputAns($maps);


//
//
//
//
// 数を均等に分割して確率を計算する
function calcEvenProbability($n, $except = 0, $switch = 0, $loop, $k): array {
    $even_probabilities = [];
    for($i = 0; $i < $n - 1; $i++) {
        if($k === 5) {
            $even_probabilities[$i] = intval((100 - $except - $switch) / $n);
        } else {
            $even_probabilities[$i] = intval((100 - $except) / $n);
        }
    }

    if($k === 5) {
        $even_probabilities[$n - 1] = 100 - $except - $switch - array_sum($even_probabilities);
    } else {
        $even_probabilities[$n - 1] = 100 - $except - array_sum($even_probabilities);
    }
    return $even_probabilities;
}


function initalizeByHighScore($target): array {
    $results = [];
    for($i = 0; $i < strlen($target) - 1; $i++) {
        $arr = array_fill(0, 12, 0);
        $key_next = $i + 1;
        $arr[$key_next] = 100;
        $char_next = substr($target, $key_next, 1);
        $results[] = [$char_next, $arr];
    }
    $arr = array_fill(0, 12, 0);
    $key_next = 0;
    $arr[$key_next] = 100;
    $char_next = substr($target, $key_next, 1);
    $results[] = [$char_next, $arr];

    $i_pre = $i;
    for($i = $i_pre + 1; $i < 12; $i++) {
        $arr = array_fill(0, 12, 0);
        $arr[0] = 100;
        $results[] = ['a', $arr];
    }
    return $results;
}

function outputAns($maps) {
    foreach ($maps as $map) {
        $char_next = $map[0];
        $arr = $map[1];
        echo $char_next . ' ' . implode(' ', $arr) . PHP_EOL;
    }
}





