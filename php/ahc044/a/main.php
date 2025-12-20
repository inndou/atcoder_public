<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l] = fscanf(STDIN, "%d %d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// $tの累積和
$t_cums[0] = 0;
for($i = 1; $i <= $n; $i++) {
    $t_cums[$i] = $t_cums[$i - 1] + $ts[$i - 1];
}

// ランダムに割り当てられる上限
$deploy_limits = [];
$deploy_limit_rests = [];
for($i = 0; $i < $n; $i++) {
    $t = $ts[$i];
    $deploy_limit = intdiv($t, 500000 / 100 / 2);
    $deploy_limit_rest = $t - $deploy_limit * (500000 / 100 / 2);
    $deploy_limits[] = $deploy_limit;
    $deploy_limit_rests[] = $deploy_limit_rest;
}
$pair_rest = 200 - array_sum($deploy_limits);
arsort($deploy_limit_rests);

foreach ($deploy_limit_rests as $key => $deploy_limit_rest) {
    $deploy_limits[$key]++;
    $pair_rest--;
    if ($pair_rest === 0) {
        break;
    }
}

// ランダムに割り当てる
$deploys = [];
for($i = 0; $i < $n; $i++) {
    $deploy_limit = $deploy_limits[$i];
    for($j = 0; $j < $deploy_limit; $j++) {
        $deploys[] = $i;
    }
}
shuffle($deploys);

// 初期設定
for ($i = 0; $i < $n; $i++) {
    $a = initializeAB();
    $b = initializeAB();
    $abs[] = [$a, $b];
}

// 100回のループでok
//$try_max = 100;
$try_max = 2000;
//$calclute_score_l = $l;
$calclute_score_l = 20000;
$score_cur = calculateScore($calclute_score_l);
$score_max = PHP_INT_MIN;
$abs_score_max = $abs;
for($i = 0; $i < $try_max; $i++) {
    $abs_tmps = $abs;
    $abs = tryChange($abs); // 0.4s 100回
//    $abs = tryChangeB($abs); // 0.4s 100回
    $score = calculateScore($calclute_score_l); // 13s 100回
//    // 局所探索法
//    if($score > $score_max) { // 採用
//        $score_max = $score;
//    } else { // 不採用
//        $abs = $abs_tmps;
//    }


    // 焼きなまし法
    $temperature = 1000 * (1 - $i / $try_max);
    if($score > $score_cur) { // 採用
        $score_cur = $score;
    } else { // 不採用
        $probability = exp(($score - $score_cur) / $temperature);
        if($probability > (random_int(0, getrandmax()) / getrandmax())) {
            $score_cur = $score;
        } else {
            $abs = $abs_tmps;
        }
    }

    if($score > $score_max) {
        $score_max = $score;
        $abs_score_max = $abs;
    }
}
$abs = $abs_score_max;
outputAns();
//$score = calculateScore($l);
//echo "score: {$score}" . PHP_EOL;

// tryChange
function tryChange($abs) {
    $rand_start = random_int(0, 100);
    $rand_stop = random_int(0, 100);
    if($rand_start > $rand_stop) {
        [$rand_start, $rand_stop] = [$rand_stop, $rand_start];
    }
    $abs_prefix = array_slice($abs, 0, $rand_start);
    $abs_middle = array_slice($abs, $rand_start, $rand_stop - $rand_start);
    $abs_suffix = array_slice($abs, $rand_stop);

    // 逆にする
    $abs_middle = array_reverse($abs_middle);

    $abs = array_merge($abs_prefix, $abs_middle, $abs_suffix);
    return $abs;
}

function tryChangeB($abs) {
    $rand_a = random_int(0, 99);
    $rand_b = random_int(0, 99);
    $rand_a_sub = random_int(0, 1);
    $rand_b_sub = random_int(0, 1);

    // 逆にする
    [$abs[$rand_a][$rand_a_sub], $abs[$rand_b][$rand_b_sub]]
        = [$abs[$rand_b][$rand_b_sub], $abs[$rand_a][$rand_a_sub]];

    return $abs;
}





function calculateScore(int $l): int {
    global $edges, $ts;

    $score_sum = 0;
    $pos_counts = [];
    $pos = 0;
    for ($i = 0; $i < $l; $i++) {
        $pos_pre = $pos;
        $pos_count_pre = $pos_counts[$pos_pre] ?? 0;
        // 奇数偶数による$a, $bの割り当て
        if($pos_count_pre % 2 === 1) {
            $pos = $edges[$pos][0];
        } else {
            $pos = $edges[$pos][1];
        }

        $pos_counts[$pos_pre] ??= 0;
        $pos_counts[$pos_pre]++;
    }

    foreach ($pos_counts as $pos => $pos_count) {
        $score = 10 ** 6 - abs($pos_count - $ts[$pos]);
        $score_sum += $score;
    }
    return $score_sum;
}

function initializeAB(): int {
    // 比例に応じたランダム割り当て
    global $deploys;
    return array_pop($deploys);
};

function outputAns(): void {
    global $edges;
    foreach($edges as $ab) {
        [$a, $b] = $ab;
        echo "{$a} {$b}" . PHP_EOL;
    }
}




