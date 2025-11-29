<?php

// 1. 入力
fscanf(STDIN, "%d %d %d %d %d", $n, $t_max, $m, $k, $l);

$nodes = [];
$group_velocities = [];
$belongs_to = [];
$groups = [];

// 初期化
for ($i = 0; $i < $n; $i++) {
    fscanf(STDIN, "%d %d %d %d", $x, $y, $vx, $vy);
    $nodes[$i] = [$x, $y]; // 座標は浮動小数点で管理してもよいが、初期は整数
    $belongs_to[$i] = $i;
    $groups[$i] = [$i];
    $group_velocities[$i] = [$vx, $vy];
}

$merges_done = 0;
$merges_required = $n - $m; // 290回
$next_merge_turn = 0; // 次に結合を行うべきターン（ペース配分用）

// 2. シミュレーション
for ($t = 0; $t < $t_max; $t++) {

    // --- 結合フェーズ ---
    // まだ結合が必要かチェック
    if ($merges_done < $merges_required) {

        // ペース配分: 「良い相手が見つかった」または「時間がなくなってきた」場合に結合
        // 残りターン数と残り結合数を見て、遅れていたら強制的に結合する
        $turns_remaining = $t_max - $t;
        $merges_remaining = $merges_required - $merges_done;

        // 「焦り度」: 1ターンに何回結合しないといけないか（通常は1以下）
        // 余裕があるうちは、距離が近いときだけ結合する
        $must_merge = ($merges_remaining >= $turns_remaining);

        // ターゲットとなるグループ（サイズがK未満のもの）を探す
        // 常に配列の先頭の方から埋めていく戦略をとる（探索効率化）
        $target_g_id = -1;
        foreach ($groups as $g_id => $members) {
            if (count($members) < $k) {
                $target_g_id = $g_id;
                break;
            }
        }

        if ($target_g_id !== -1) {
            $best_pair = null;
            $min_dist_sq = PHP_FLOAT_MAX;

            // ターゲットに対して、最も近い有効な結合相手を探す
            // 全ペア探索(N^2)ではなく、ターゲットvsその他(N)なので高速
            [$tx, $ty] = $nodes[$groups[$target_g_id][0]]; // グループ内の代表点（誰でも位置は同じはず）

            foreach ($groups as $partner_g_id => $members) {
                if ($target_g_id === $partner_g_id) continue;
                if (count($groups[$target_g_id]) + count($members) > $k) continue;

                [$px, $py] = $nodes[$members[0]];

                // トーラス距離計算
                $dx = abs($tx - $px);
                $dy = abs($ty - $py);
                $dx = ($dx > $l / 2) ? $l - $dx : $dx;
                $dy = ($dy > $l / 2) ? $l - $dy : $dy;

                $dist_sq = $dx * $dx + $dy * $dy;

                if ($dist_sq < $min_dist_sq) {
                    $min_dist_sq = $dist_sq;
                    $best_pair = $partner_g_id;

                    // 距離0なら即決
                    if ($dist_sq == 0) break;
                }
            }

            // 結合を実行するか判定
            // 閾値: 距離の二乗が 4000000 (距離2000) 以内なら結合、または強制結合フラグが立っているか
            // ※3ターンに1回くらいのペースで結合したいので、$t % 3 == 0 で許可などを入れるのもあり

            // 簡易ロジック:
            // 1. 非常に近い (dist < 500) なら即結合
            // 2. ペースが遅れている ($t >= $next_merge_turn) なら一番マシなやつと結合

            $do_merge = false;
            if ($best_pair !== null) {
                if ($min_dist_sq < 250000) { // 距離500以内なら無条件で結合
                    $do_merge = true;
                } elseif ($t >= $next_merge_turn) {
                    $do_merge = true;
                } elseif ($must_merge) {
                    $do_merge = true;
                }
            }

            if ($do_merge && $best_pair !== null) {
                // 結合実行
                // 出力形式: time i j (iとjは各グループの代表者でOK)
                $n1 = $groups[$target_g_id][0];
                $n2 = $groups[$best_pair][0];

                echo "{$t} {$n1} {$n2}" . PHP_EOL;

                // データの更新
                $g_main = $target_g_id;
                $g_sub  = $best_pair;

                $size_main = count($groups[$g_main]);
                $size_sub  = count($groups[$g_sub]);
                $total_size = $size_main + $size_sub;

                [$vx1, $vy1] = $group_velocities[$g_main];
                [$vx2, $vy2] = $group_velocities[$g_sub];

                $new_vx = ($size_main * $vx1 + $size_sub * $vx2) / $total_size;
                $new_vy = ($size_main * $vy1 + $size_sub * $vy2) / $total_size;

                // グループ統合
                foreach ($groups[$g_sub] as $member_idx) {
                    $belongs_to[$member_idx] = $g_main;
                    $groups[$g_main][] = $member_idx;
                }
                unset($groups[$g_sub]);

                $group_velocities[$g_main] = [$new_vx, $new_vy];

                $merges_done++;
                // 次の結合目標時刻を設定（均等に分散させるため、残り時間 ÷ 残り回数 を足す）
                if ($merges_required > $merges_done) {
                    $step = ($t_max - $t) / ($merges_required - $merges_done);
                    $next_merge_turn = $t + $step;
                }
            }
        }
    }

    // --- 移動フェーズ ---
    // ここは全ノード回しても300回なので高速
    foreach ($nodes as $i => &$pos) {
        $g_id = $belongs_to[$i];
        [$vx, $vy] = $group_velocities[$g_id];

        $pos[0] += $vx;
        $pos[1] += $vy;

        // トーラス補正 (PHPの%演算子の負数対策)
        $pos[0] = ($pos[0] % $l + $l) % $l;
        $pos[1] = ($pos[1] % $l + $l) % $l;
    }
    unset($pos); // 参照を切る
}






















