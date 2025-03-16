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



function initializeAB(): int {
    // 比例に応じたランダム割り当て
    global $deploys;

    $result = array_pop($deploys);

//    // 初期の累積和による割り当て
//    global $t_cums, $deploys, $deploy_limits;
//    $need_loop_again = true;
//    while ($need_loop_again) {
//        $need_loop_again = false;
//        $random_number = random_int(1, 500000);
//        $ok = 0;
//        $ng = count($t_cums);
//        while ($ng - $ok > 1) {
//            $mid = intdiv($ok + $ng, 2);
//            if ($t_cums[$mid] <= $random_number) {
//                $ok = $mid;
//            } else {
//                $ng = $mid;
//            }
//        }
//        $result = $ok;
//
//        $deploy_pre = $deploys[$result] ??= 0;
//        $deploy_limit = $deploy_limits[$result];
//        if ($deploy_pre < $deploy_limit) {
//            // ok
//            $deploy_limits[$result]--;
//        } else {
//            // ng
//            $need_loop_again = true;
//        }
//    }

    return $result;
};

function outputAns(): void {
    global $abs;
    foreach($abs as $ab) {
        [$a, $b] = $ab;
        echo "{$a} {$b}" . PHP_EOL;
    }
}

















