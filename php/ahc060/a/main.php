<?php
/**
 * Ultra-light SA (fast):
 * - No shuffle() in simulation (major speedup)
 * - Very small eval steps and iterations
 * - No exp(); hill-climb with tiny random acceptance
 *
 * Fix:
 * - "実質無限ループ"対策：ショップでdup→rollbackが連発するハマりを防ぐ
 *   => rollback_streak_limit を超えたら強制的に受理(rollbackしない)
 */

[$n, $m, $k, $t] = fscanf(STDIN, "%d %d %d %d");

$graphs = array_fill(0, $n, []);
for ($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $graphs[$a][] = $b;
    $graphs[$b][] = $a;
}
for ($i = 0; $i < $n; $i++) {
    fscanf(STDIN, "%d %d"); // coords ignored
}

mt_srand(123456);

/**
 * ランダムに「直前の移動元(last_from)以外」を1つ選ぶ
 * shuffleしないので高速
 */
function pickNext(array $neighbors, int $ban): int {
    $deg = count($neighbors);
    if ($deg === 1) return $neighbors[0];

    // まずランダムに数回当ててみる（ほぼ当たる）
    for ($i = 0; $i < 3; $i++) {
        $to = $neighbors[mt_rand(0, $deg - 1)];
        if ($to !== $ban) return $to;
    }
    // ダメなら線形に探す（最悪でもdegは小さめ）
    foreach ($neighbors as $to) {
        if ($to !== $ban) return $to;
    }
    // 念のため（理論上起きにくい）
    return $neighbors[0];
}

/**
 * @param array $params
 * @param bool $record
 * @param int $stepLimit 評価用は小さく、本番は $t
 * @param int $seed
 * @return int score
 */
function simulate(array $params, bool $record, int $stepLimit, int $seed): int {
    global $n, $k, $graphs;

    mt_srand($seed);

    $action_cnt = 0;

    $is_reds = array_fill(0, $n, false);
    for ($i = 0; $i < $k; $i++) $is_reds[$i] = true;

    $icecream_sets = array_fill(0, $k, []);
    $icecream = '';
    $action_stacks = [];

    // snapshot
    $node_snapshot = 0;
    $node_prev_snapshot = -1;
    $action_cnt_snapshot = 0;
    $is_reds_snapshots = $is_reds;
    $action_stack_snapshots = [];
    $icecream_set_snapshots = $icecream_sets;
    $icecream_snapshot = '';

    // ★ハマり防止（rollback連続回数制限）
    $rollback_streak = 0;
    $rollback_streak_limit = 15; // 10～50で調整。小さいほどハマりに強い

    $cur = 0;
    $last_from = -1;

    $treeCount = $n - $k;
    $redTarget = (int)round($treeCount * $params['red_target']);
    if ($redTarget < 0) $redTarget = 0;
    if ($redTarget > $treeCount) $redTarget = $treeCount;
    $redCount = 0;

    $len_limit = (int)$params['len_limit'];
    if ($len_limit < 0) $len_limit = 0;

    while ($action_cnt < $stepLimit) {
        $neighbors = $graphs[$cur];

        // 軽い戦略：コーン長いときは「近所に店があれば」店へ寄る（shuffleせず走査）
        $next = -1;
        if ($len_limit > 0 && strlen($icecream) >= $len_limit) {
            foreach ($neighbors as $to) {
                if ($to === $last_from) continue;
                if ($to < $k) { $next = $to; break; }
            }
        }
        if ($next === -1) {
            $next = pickNext($neighbors, $last_from);
        }

        // 行動1
        if ($record) $action_stacks[] = (string)$next;
        $action_cnt++;

        $last_from = $cur;
        $cur = $next;

        if ($cur < $k) {
            $dup = isset($icecream_sets[$cur][$icecream]);

            // ★ハマり防止：rollback連発しすぎたら強制的に受理する
            $canRollback = ($dup
                && $rollback_streak < $rollback_streak_limit
                && mt_rand(1, 100) <= (int)$params['p_rollback']
            );

            if ($canRollback) {
                $rollback_streak++;

                // rollback
                $cur        = $node_snapshot;
                $last_from  = $node_prev_snapshot;
                $action_cnt = $action_cnt_snapshot;

                $is_reds = $is_reds_snapshots;
                $icecream_sets = $icecream_set_snapshots;
                $icecream = $icecream_snapshot;
                if ($record) $action_stacks = $action_stack_snapshots;
                continue;
            } else {
                // rollbackしない（または強制受理）
                $rollback_streak = 0;

                $icecream_sets[$cur][$icecream] = true;

                // snapshot
                $node_snapshot = $cur;
                $node_prev_snapshot = $last_from;
                $action_cnt_snapshot = $action_cnt;
                $is_reds_snapshots = $is_reds;
                $icecream_set_snapshots = $icecream_sets;
                $icecream_snapshot = '';
                if ($record) $action_stack_snapshots = $action_stacks;

                $icecream = '';
            }
        } else {
            // 木に着いたら rollback streak をリセット（変化が起きるので）
            $rollback_streak = 0;

            // 収穫
            $icecream .= ($is_reds[$cur] ? 'R' : 'W');

            // 赤化（W木のみ）
            if (!$is_reds[$cur] && $action_cnt < $stepLimit) {
                $p = (int)$params['p_flip'];
                // 目標未達なら少し強め
                if ($redCount < $redTarget) $p = min(100, $p + 10);

                if (mt_rand(1, 100) <= $p) {
                    if ($record) $action_stacks[] = "-1";
                    $action_cnt++;
                    if ($action_cnt > $stepLimit) break;
                    $is_reds[$cur] = true;
                    $redCount++;
                }
            }
        }
    }

    $score = 0;
    for ($i = 0; $i < $k; $i++) $score += count($icecream_sets[$i]);

    if ($record) {
        echo implode(PHP_EOL, $action_stacks), PHP_EOL;
    }
    return $score;
}

function evalScore(array $params, int $T_eval): int {
    $h = 0;
    $h ^= (int)$params['p_flip'] * 1000;
    $h ^= ((int)$params['p_rollback'] * 1000) << 1;
    $h ^= ((int)round($params['red_target'] * 100000)) << 2;
    $h ^= ((int)$params['len_limit']) << 3;
    $seed = 424242 ^ $h;

    return simulate($params, false, $T_eval, $seed);
}

// -------------------- Ultra-light SA --------------------
// 評価は超短く
$T_eval = 800;   // 400～800くらいで。軽さ最優先
$ITER   = 200;    // 回数は控えめ

$params = [
    'p_flip' => 3,         // intで扱う（軽量化）
    'p_rollback' => 95,
    'red_target' => 0.45,
    'len_limit' => 10,
];

$curScore = evalScore($params, $T_eval);
$bestParams = $params;
$bestScore = $curScore;

for ($it = 0; $it < $ITER; $it++) {
    $np = $params;

    // 近傍（整数中心で軽く）
    $r = mt_rand(0, 3);
    if ($r === 0) {
        $np['p_flip'] = max(0, min(30, $np['p_flip'] + mt_rand(-2, 2)));
    } elseif ($r === 1) {
        $np['p_rollback'] = max(0, min(100, $np['p_rollback'] + mt_rand(-2, 2)));
    } elseif ($r === 2) {
        $np['red_target'] = max(0.0, min(1.0, $np['red_target'] + mt_rand(-3, 3) / 100.0));
    } else {
        $np['len_limit'] = max(0, min(20, $np['len_limit'] + mt_rand(-1, 1)));
    }

    $newScore = evalScore($np, $T_eval);
    $delta = $newScore - $curScore;

    // 超軽量受理：改善なら受理、悪化でも 3% で受理（焼きなましっぽさ）
    if ($delta >= 0 || mt_rand(1, 100) <= 3) {
        $params = $np;
        $curScore = $newScore;

        if ($newScore > $bestScore) {
            $bestScore = $newScore;
            $bestParams = $np;
        }
    }
}

// -------------------- Final output (full T) --------------------
simulate($bestParams, true, $t, 999999);

