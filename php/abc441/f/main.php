<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$price_values = [];
$dp_curs = [];
$dp_curs[0] = 0;
// ナップサック
for ($i = 1; $i < $n + 1; $i++) {
    [$p, $v] = fscanf(STDIN, "%d %d");
    $dp_nexts = $dp_curs;
    foreach($dp_curs as $price_cur => $value_cur) {
        if($price_cur + $p <= $m) {
            if (isset($dp_nexts[$price_cur + $p]) === true) {
                $dp_nexts[$price_cur + $p] = max($dp_nexts[$price_cur + $p], $value_cur + $v);
            } else {
                $dp_nexts[$price_cur + $p] = $value_cur + $v;
            }
        }
        if(isset($dp_nexts[$price_cur]) === true) {
            $dp_nexts[$price_cur] = max($dp_nexts[$price_cur], $value_cur);
        } else {
            $dp_nexts[$price_cur] = $value_cur;
        }
    }
    $dp_curs = $dp_nexts;
    $price_values[] = [$p, $v];
}

ksort($dp_curs);

$max = -1;
$total_counts = [];
foreach ($dp_curs as $price_sum => $value_sum) {
    $max = max($max, $value_sum);
}


foreach ($dp_curs as $price_sum => $value_sum) {
    if($value_sum === $max) {
        dfs($price_sum, []);
    }
}
// TODO memo
$memo = [];
function dfs($price_sum, $counts) {
    global $dp_curs, $price_values, $total_counts, $counts;
    $value_sum = $dp_curs[$price_sum];

    if($price_sum === 0) {
        foreach($counts as $index => $tmp) {
            $total_counts[$index] ??= 0;
            $total_counts[$index]++;

        }
//        print_r($counts);
        return;
    }

    foreach ($price_values as $key => $price_value_tmps) {
        if(isset($counts[$key + 1]) === true) continue;
        [$price, $value] = $price_value_tmps;
        if(isset($dp_curs[$price_sum - $price]) === true) {
            if($dp_curs[$price_sum - $price] === $value_sum - $value) {
                $counts[$key + 1] = true;
                dfs($price_sum - $price, $counts);
                array_pop($counts);
            }
        }
    }
}

ksort($total_counts);
$total_count_max = max($total_counts);
$ans = '';
for($i = 1; $i < $n + 1; $i++) {
    if(isset($total_counts[$i]) === false) {
        $ans .= 'C';
    } else if($total_counts[$i] === $total_count_max) {
        $ans .= 'A';
    } else {
        $ans .= 'B';
    }
}
echo $ans . PHP_EOL;


//echo $max . PHP_EOL;

// TODO DPの復元
// TODO bit全探索 x
// TODO グラフ問題？ 計算量増えない？ あり？ 辺の数が1000 * 1000の可能性
//   - dfs + memo化 + 値の整合性 で絞れる











