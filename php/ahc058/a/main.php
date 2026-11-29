<?php

// 時間計測開始
$start_time = microtime(true);
$TIME_LIMIT = 1.75; // 安全マージンをとって1.75秒

// --- 入力読み込み ---
fscanf(STDIN, "%d %d %d %d", $N, $L, $T, $K);
$A = array_map('intval', explode(' ', trim(fgets(STDIN))));
$C = [];
for($i = 0; $i < $L; $i++) {
    $row = array_map('intval', explode(' ', trim(fgets(STDIN))));
    foreach($row as $val) $C[] = $val; // 1次元配列に展開
}

// 定数
$NUM_MACHINES = $N * $L;

// --- 1. 初期解の生成 (チューニング済みGreedy) ---
// パラメータ設定
$CHAIN_PENALTY = 0.05; // 0.0001だと厳しすぎて初期解が死ぬため緩和

$solution = [];
$apple = $K;
$nums = array_fill(0, $NUM_MACHINES, 1);
$powers = array_fill(0, $NUM_MACHINES, 0);

// 時間係数の事前計算 (高速化)
$time_factors = [];
for($t = 0; $t < $T; $t++) {
    $rem = $T - $t;
    // Level 0: rem
    // Level 1: rem^2 / 2
    // Level 2: rem^3 / 6
    // Level 3: rem^4 / 24
    $rem2 = $rem * $rem;
    $rem3 = $rem2 * $rem;
    $rem4 = $rem3 * $rem;
    $time_factors[$t] = [
        $rem,
        $rem2 / 2.0,
        $rem3 / 6.0,
        $rem4 / 24.0
    ];
}

// Greedy構築ループ
for ($t = 0; $t < $T; $t++) {
    $best_roi = -1.0;
    $best_move = -1;
    $best_cost = 0;

    // 高速化のためループ構造を最適化
    for ($lv = 0; $lv < $L; $lv++) {
        $tf = $time_factors[$t][$lv];
        $offset = $lv * $N;

        for ($sub_id = 0; $sub_id < $N; $sub_id++) {
            $idx = $offset + $sub_id;

            // コスト計算
            $cost = $C[$idx] * ($powers[$idx] + 1);

            // 買えないならスキップ (Greedy構築時は厳密に)
            if ($cost > $apple) continue;

            $base = $A[$sub_id];
            $cnt = $nums[$idx];

            // 連鎖チェック (簡易版)
            $chain_ok = true;
            if ($lv > 0) {
                // 直下のレベルのPowerが0なら効果が出ない
                $lower_idx = $offset - $N + $sub_id;
                if ($powers[$lower_idx] == 0) $chain_ok = false;
            }

            $gain = $base * $cnt * $tf;
            if (!$chain_ok) $gain *= $CHAIN_PENALTY;

            // ROI (Return On Investment)
            $roi = $gain / max(1, $cost);

            if ($roi > $best_roi) {
                $best_roi = $roi;
                $best_move = $idx;
                $best_cost = $cost;
            }
        }
    }

    if ($best_move !== -1) {
        $solution[$t] = $best_move;
        $apple -= $best_cost;
        $powers[$best_move]++;
    } else {
        $solution[$t] = -1;
    }

    // ターン終了処理 (シミュレーション)
    // 1. Level 0 -> Apple
    for ($j = 0; $j < $N; $j++) {
        if ($powers[$j] > 0) {
            $apple += $A[$j] * $nums[$j] * $powers[$j];
        }
    }
    // 2. Level 1..3 -> Machine (昇順)
    for ($lv = 1; $lv < $L; $lv++) {
        $offset_curr = $lv * $N;
        $offset_prev = $offset_curr - $N;
        for ($j = 0; $j < $N; $j++) {
            $idx_curr = $offset_curr + $j;
            if ($powers[$idx_curr] > 0) {
                $nums[$offset_prev + $j] += $nums[$idx_curr] * $powers[$idx_curr];
            }
        }
    }
}

// 初期スコア
$best_solution = $solution;
$current_score = $apple;
$best_score = $current_score;

// --- 2. 山登り法 (Hill Climbing) ---
// 関数呼び出しを排除し、ループ内インライン化で高速化
$iter_count = 0;

// シミュレーション用バッファ (メモリ確保コスト削減)
$sim_nums = array_fill(0, $NUM_MACHINES, 1);
$sim_powers = array_fill(0, $NUM_MACHINES, 0);

while (true) {
    $iter_count++;
    if ($iter_count % 100 === 0) {
        if ((microtime(true) - $start_time) > $TIME_LIMIT) break;
    }

    // 近傍探索: 1箇所変更
    $turn = mt_rand(0, $T - 1);
    $old_move = $solution[$turn];

    // 変更候補: 待機(-1) or ランダムなマシン
    // 待機を多めに混ぜると詰まりにくい
    if (mt_rand(0, 5) === 0) {
        $new_move = -1;
    } else {
        $new_move = mt_rand(0, $NUM_MACHINES - 1);
    }

    if ($old_move === $new_move) continue;

    $solution[$turn] = $new_move;

    // --- 高速シミュレーション開始 ---
    $sim_apple = $K;
    // 配列リセット (fillよりループ代入が速い場合もあるが、単純化)
    for($k=0; $k<$NUM_MACHINES; ++$k) {
        $sim_nums[$k] = 1;
        $sim_powers[$k] = 0;
    }

    // 500ターン回す
    for ($t = 0; $t < $T; $t++) {
        $mv = $solution[$t];

        // 強化
        if ($mv !== -1) {
            // インライン展開: $C[$mv] * ($sim_powers[$mv] + 1)
            $c = $C[$mv] * ($sim_powers[$mv] + 1);
            if ($sim_apple >= $c) {
                $sim_apple -= $c;
                $sim_powers[$mv]++;
            } else {
                // お金が足りない場合は買わない (solution配列はそのままだが、効果は発揮しない)
            }
        }

        // 生産 Lv0
        for ($j = 0; $j < $N; $j++) {
            if ($sim_powers[$j] > 0) {
                $sim_apple += $A[$j] * $sim_nums[$j] * $sim_powers[$j];
            }
        }

        // 生産 Lv1..3 (昇順処理)
        for ($lv = 1; $lv < $L; $lv++) {
            $offset_curr = $lv * $N;
            $offset_prev = $offset_curr - $N;
            for ($j = 0; $j < $N; $j++) {
                $idx_curr = $offset_curr + $j;
                if ($sim_powers[$idx_curr] > 0) {
                    $sim_nums[$offset_prev + $j] += $sim_nums[$idx_curr] * $sim_powers[$idx_curr];
                }
            }
        }
    }
    $new_score = $sim_apple;
    // --- シミュレーション終了 ---

    // 判定: スコアが上がれば採用 (山登り法)
    if ($new_score > $current_score) {
        $current_score = $new_score;
        if ($current_score > $best_score) {
            $best_score = $current_score;
            $best_solution = $solution; // 配列コピー
        }
    } else {
        // 却下: 元に戻す
        $solution[$turn] = $old_move;
    }
}

// --- 3. 最終結果出力 ---
// 整合性チェックを行いながら出力
$final_apple = $K;
// $final_nums は出力には不要だが計算には必要
$final_nums = array_fill(0, $NUM_MACHINES, 1);
$final_powers = array_fill(0, $NUM_MACHINES, 0);

for ($t = 0; $t < $T; $t++) {
    $move = $best_solution[$t];
    $actual_move = -1;

    if ($move !== -1) {
        $cost = $C[$move] * ($final_powers[$move] + 1);
        if ($final_apple >= $cost) {
            $final_apple -= $cost;
            $final_powers[$move]++;
            $actual_move = $move;
        }
    }

    // 出力
    if ($actual_move === -1) {
        echo "-1" . PHP_EOL;
    } else {
        $lv = intdiv($actual_move, $N);
        $id = $actual_move % $N;
        echo "$lv $id" . PHP_EOL;
    }

    // 生産処理
    for ($j = 0; $j < $N; $j++) {
        if ($final_powers[$j] > 0) {
            $final_apple += $A[$j] * $final_nums[$j] * $final_powers[$j];
        }
    }
    for ($lv = 1; $lv < $L; $lv++) {
        $offset_curr = $lv * $N;
        $offset_prev = $offset_curr - $N;
        for ($j = 0; $j < $N; $j++) {
            $idx_curr = $offset_curr + $j;
            if ($final_powers[$idx_curr] > 0) {
                $final_nums[$offset_prev + $j] += $final_nums[$idx_curr] * $final_powers[$idx_curr];
            }
        }
    }
}
?>
















































