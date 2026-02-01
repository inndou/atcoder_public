<?php

//[$n] = fscanf(STDIN, "%d");
/**
 * $n: 頂点数 100
 * $m: 辺数
 * $k: アイスクリームショップの数 10
 * $t: 行動可能数 10,000
 */
[$n, $m, $k, $t] = fscanf(STDIN, "%d %d %d %d");

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $graphs[$a][] = $b;
    $graphs[$b][] = $a;
}
for($i = 0; $i < $n; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
}

$action_cnt = 0;
$is_first_action = true;
$is_reds = array_fill(0, $n, false);
$icecream_sets = array_fill(0, $k, []);
$icecream = '';
for($i = 0; $i < $k; $i++) {
    $is_reds[$i] = true;
}
$action_stacks = [];
dfs(0, -1, 0);
echo implode(PHP_EOL, $action_stacks) . PHP_EOL;

$hoge = '';

function dfs(int $node, int $node_prev): void {
    global $graphs, $t, $k, $action_cnt, $is_first_action, $is_reds, $action_stacks, $icecream, $icecream_sets;
    global $node_snapshot, $node_prev_snapshot, $action_cnt_snapshot, $is_reds_snapshots, $action_stack_snapshots, $icecream_set_snapshots;

    // 行動回数
    if($action_cnt >= $t) {
        return;
    }
    // 行動
    if($is_first_action === false) {
        // 移動
        $action_stacks[] = $node;
        $action_cnt++;

        if($node < $k) { // アイスの積み下ろし
            if(mt_rand(1, 100) < 99 && isset($icecream_sets[$node][$icecream])) { // ng スナップショット戻す
                $node = $node_snapshot;
                $node_prev = $node_prev_snapshot;
                $icecream = '';
                $action_cnt = $action_cnt_snapshot;
                $is_reds = $is_reds_snapshots;
                $action_stacks = $action_stack_snapshots;
                $icecream_sets = $icecream_set_snapshots;
            } else {// ok スナップショット
                $icecream_sets[$node][$icecream] = true;
                $node_snapshot = $node;
                $node_prev_snapshot = $node_prev;
                $icecream = '';
                $action_cnt_snapshot = $action_cnt;
                $is_reds_snapshots = $is_reds;
                $action_stack_snapshots = $action_stacks;
                $icecream_set_snapshots = $icecream_sets;
            }
        } else { // アイスの積み上げ
            if($is_reds[$node] === true) {
                $icecream .= 'R';
            } else {
                $icecream .= 'W';
            }
        }

        // 赤への変化
        if($is_reds[$node] === false) {
            if ($action_cnt <= $t - 1) {
                if (mt_rand(1, 100) < 3) {
                    $action_stacks[] = -1;
                    $action_cnt++;
                    $is_reds[$node] = true;
                }
            }
        }
    }
    $is_first_action = false;

    $paths = $graphs[$node];
    shuffle($paths);
    foreach ($paths as $neighbor_node) {


        // 戻り道禁止
        if ($neighbor_node === $node_prev) {
            continue;
        }

        dfs($neighbor_node, $node);
    }
}


