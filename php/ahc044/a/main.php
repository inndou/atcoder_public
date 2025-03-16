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

outputAns();

echo calculateScore();


function calculateScore(): int {
    global $l, $abs, $ts;

    $score_sum = 0;
    $pos_counts = [];
    $pos = 0;
    for ($i = 0; $i < $l; $i++) {
        $pos_pre = $pos;
        $pos_count_pre = $pos_counts[$pos_pre] ?? 0;
        // 奇数偶数による$a, $bの割り当て
        if($pos_count_pre % 2 === 1) {
            $pos = $abs[$pos][0];
        } else {
            $pos = $abs[$pos][1];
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
    global $abs;
    foreach($abs as $ab) {
        [$a, $b] = $ab;
        echo "{$a} {$b}" . PHP_EOL;
    }
}

















