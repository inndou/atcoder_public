<?php

//[$n] = fscanf(STDIN, "%d");
[$rt, $ct, $ra, $ca] = fscanf(STDIN, "%d %d %d %d");
[$n, $m, $l] = fscanf(STDIN, "%d %d %d");

$start_0s = [$rt, $ct];
$start_1s = [$ra, $ca];

// $time_actionsの作成
$time_action_0s = [];
$time = 0;
for($i = 0; $i < $m; $i++) {
    [$s, $a] = fscanf(STDIN, "%s %d");
    $time_action_0s[$time] = $s;
    $time += $a;
}
$time_0s = array_keys($time_action_0s);

$time_action_1s = [];
$time = 0;
for($i = 0; $i < $l; $i++) {
    [$t, $b] = fscanf(STDIN, "%s %d");
    $time_action_1s[$time] = $t;
    $time += $b;
}
$time_1s = array_keys($time_action_1s);

$times = array_unique(array_merge($time_0s, $time_1s));
sort($times);

$time_actions = [];
$action_pre_0 = '';
$action_pre_1 = '';
foreach($times as $time) {
    if(isset($time_action_0s[$time])) {
        $time_actions[$time][] = $time_action_0s[$time];
        $action_pre_0 = $time_action_0s[$time];
    } else {
        $time_actions[$time][] = $action_pre_0;

    }

    if(isset($time_action_1s[$time])) {
        $time_actions[$time][] = $time_action_1s[$time];
        $action_pre_1 = $time_action_1s[$time];
    } else {
        $time_actions[$time][] = $action_pre_1;
    }
}

// 末尾のactionを追加
if($n === 1) {
    echo 0 . PHP_EOL;
    exit;
}
$time_actions[$n] = ['', ''];

$position_0s = $start_0s;
$position_1s = $start_1s;
$time_pre = 0;
$ans = 0;
foreach ($time_actions as $time => $actions) {
    if($time === 0) {
        // ひとつ前のactionを実行
        $action_0 = $actions[0];
        $action_1 = $actions[1];

        $time_pre = $time;
        continue;
    }
    $time_span = $time - $time_pre;

    // すれ違い判定に用いる距離
    $is_parallel = false;
    if($action_0 === 'L' && $action_1 === 'R') { // 平衡
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = 0;
    } elseif($action_0 === 'R' && $action_1 === 'L') {
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = 0;
    } elseif($action_0 === 'U' && $action_1 === 'D') {
        $dist_v = $position_0s[0] - $position_1s[0];
        $dist_h = 0;
    } elseif($action_0 === 'D' && $action_1 === 'U') {
        $dist_v = $position_1s[0] - $position_0s[0];
        $dist_h = 0;
    } elseif($action_0 === 'L' && $action_1 === 'D') { // 直角 TODO 以下 8つ要検証
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'L' && $action_1 === 'U') {
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = $position_0s[0] - $position_1s[0];
    } elseif($action_0 === 'R' && $action_1 === 'D') {
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'R' && $action_1 === 'U') {
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = $position_0s[0] - $position_1s[0];
    } elseif($action_0 === 'U' && $action_1 === 'L') {
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = $position_0s[0] - $position_1s[0];
    } elseif($action_0 === 'U' && $action_1 === 'R') {
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = $position_0s[0] - $position_1s[0];
    } elseif($action_0 === 'D' && $action_1 === 'L') {
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'D' && $action_1 === 'R') {
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'L' && $action_1 === 'L') { // 同じ位置
        $is_parallel = true;
        $dist_h = $position_0s[1] - $position_1s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'R' && $action_1 === 'R') {
        $is_parallel = true;
        $dist_h = $position_1s[1] - $position_0s[1];
        $dist_v = $position_1s[0] - $position_0s[0];
    } elseif($action_0 === 'U' && $action_1 === 'U') {
        $is_parallel = true;
        $dist_v = $position_0s[0] - $position_1s[0];
        $dist_h = $position_1s[1] - $position_0s[1];
    } elseif($action_0 === 'D' && $action_1 === 'D') {
        $is_parallel = true;
        $dist_v = $position_1s[0] - $position_0s[0];
        $dist_h = $position_1s[1] - $position_0s[1];
    } else {
        $dist_h = -1;
        $dist_v = -1;
    }

    if($is_parallel === true) {
        if($dist_h === 0 && $dist_v === 0) { // 同じ位置にいる
            $ans += $time_span;
        }
    } else {
        if(
            $dist_h >= 0 && $dist_h <= $time_span * 2
            && $dist_v >= 0 && $dist_v <= $time_span * 2
            && $dist_h % 2 === 0
            && $dist_v % 2 === 0// パリティ
        ) { // すれ違いあり
            $ans++;
        }
    }

    if($time !== $n) {
        // 位置の更新
        $position_0s = updatePositon($action_0, $position_0s, $time_span);
        $position_1s = updatePositon($action_1, $position_1s, $time_span);

        // actionの更新
        $action_0 = $actions[0];
        $action_1 = $actions[1];

        // 時間の更新
        $time_pre = $time;
    }
}
echo $ans . PHP_EOL;

function updatePositon($action, $positions, $time_span) {
    if($action === 'L') {
        $positions[1] -= $time_span;
    } elseif($action === 'R') {
        $positions[1] += $time_span;
    } elseif($action === 'U') {
        $positions[0] -= $time_span;
    } elseif($action === 'D') {
        $positions[0] += $time_span;
    }
    return $positions;

}


//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

