<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$cardboard_lists = array_fill(1, $n * $n - 1, ['weight' => -1, 'durability' => -1, 'upper_weight' => 0]);
$map_cardboard_indexes = array_fill(0, $n, array_fill(0, $n, -1));
$cardboard_index_maps = array_fill(1, $n * $n - 1, array_fill(0, $n, []));
$cnt = 1;
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        if($i === 0 && $j === 0) continue;
        $map_cardboard_indexes[$i][$j] = $cnt;
        $cardboard_index_maps[$cnt] = [$i, $j];
        $cnt++;
    }
}

$cnt = 1;
for($i = 0; $i < $n; $i++) { // weight
    $stdin = trim(fgets(STDIN));
    $stdins = explode(' ', $stdin);
    foreach($stdins as $key => $weight) {
        if($i === 0 && $key === 0) continue;
        $cardboard_lists[$cnt]['weight'] = $weight;
        $cnt++;
    }
}
$cnt = 1;
for($i = 0; $i < $n; $i++) { // durability
    $stdin = trim(fgets(STDIN));
    $stdins = explode(' ', $stdin);
    foreach($stdins as $key => $durability) {
        if($i === 0 && $key === 0) continue;
        $cardboard_lists[$cnt]['durability'] = $durability;
        $cnt++;
    }
}

$human_cardboard_indexes = [];
$entrance_pos = [0, 0];
$actions = [];

while (true) {
    $distance_max = PHP_INT_MIN;
    $pickup_pos = [];
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) { // 最初のピックアップ位置を決める
            // 段ボールなし
            if ($map_cardboard_indexes[$i][$j] === -1) {
                continue;
            }

            if (distance($entrance_pos, [$i, $j]) > $distance_max) {
                $distance_max = distance($entrance_pos, [$i, $j]);
                $pickup_pos = [$i, $j];
            }
        }
    }
    if (count($pickup_pos) === 0) break; // 完了条件

    $actions = array_merge($actions, walk($entrance_pos, $pickup_pos));

    $actions[] = pickupCardboard($pickup_pos); //  ピックアップ

    // 次の目的地を決める
    for ($i = 0; $i < 100; $i++) {
        $cardboard_indexes = array_keys($cardboard_index_maps);
        if (count($cardboard_indexes) > 0) {
            $is_over = false;
            $has_challenge = false;
            $next_pickup_pos = $cardboard_index_maps[$cardboard_indexes[array_rand($cardboard_indexes)]];
            foreach($human_cardboard_indexes as $human_cardboard_index) {
                $has_challenge = true;
                $human_cardboards = $cardboard_lists[$human_cardboard_index];
                $durability_los = calculateDurabilityLos(
                    $human_cardboards,
                    $pickup_pos,
                    $cardboard_lists[$map_cardboard_indexes[$next_pickup_pos[0]][$next_pickup_pos[1]]],
                    $next_pickup_pos,
                    $entrance_pos
                );
                if ($human_cardboards['durability'] <= $durability_los) {
                    $is_over = true;
                    break;
                }
            }
            if ($is_over === false && $has_challenge === true) {
                $actions = array_merge($actions, walk($pickup_pos, $next_pickup_pos));
                $actions[] = pickupCardboard($next_pickup_pos); // ピックアップ
                $pickup_pos = $next_pickup_pos; // 目的地を更新
            }
        }
    }

    $actions = array_merge($actions, walk($pickup_pos, $entrance_pos));

    $actions[] = dropdownCardboard($entrance_pos); // ドロップ
}

foreach ($actions as $action) {
    if ($action === '') continue;
    echo $action . PHP_EOL;
}


function walk(array $a_pos, array $b_pos): array {
    global $human_cardboard_indexes, $cardboard_lists;

    $actions = [];

    // 縦移動
    if ($a_pos[0] < $b_pos[0]) {
        for ($i = $a_pos[0]; $i < $b_pos[0]; $i++) {
            $actions[] = 'D';
            applyDurabilityLoss();
        }
    } elseif ($a_pos[0] > $b_pos[0]) {
        for ($i = $a_pos[0]; $i > $b_pos[0]; $i--) {
            $actions[] = 'U';
            applyDurabilityLoss();
        }
    }

    // 横移動
    if ($a_pos[1] < $b_pos[1]) {
        for ($i = $a_pos[1]; $i < $b_pos[1]; $i++) {
            $actions[] = 'R';
            applyDurabilityLoss();
        }
    } elseif ($a_pos[1] > $b_pos[1]) {
        for ($i = $a_pos[1]; $i > $b_pos[1]; $i--) {
            $actions[] = 'L';
            applyDurabilityLoss();
        }
    }

    return $actions;
}

/**
 * 持っている段ボールそれぞれの耐久力を、
 * その箱の上に載っている合計重量分だけ減少させる
 */
function applyDurabilityLoss(): void {
    global $human_cardboard_indexes, $cardboard_lists;

    foreach ($human_cardboard_indexes as $idx) {
        // upper_weight フィールドに「この箱の上に載っている重さ」が保持されている想定
        $loss = $cardboard_lists[$idx]['upper_weight'];
        $cardboard_lists[$idx]['durability'] -= $loss;

        if ($cardboard_lists[$idx]['durability'] <= 0) {
            throw new Exception("Box {$idx} is crushed during move");
        }
    }
}


function pickupCardboard($pickup_pos): string {
    global $map_cardboard_indexes, $cardboard_index_maps, $human_cardboard_indexes, $cardboard_lists;

    $pickup_cardboard_index = $map_cardboard_indexes[$pickup_pos[0]][$pickup_pos[1]];
    // バリデーション
    if($pickup_cardboard_index === -1) {
        throw new Exception('Pickup cardboard_index is invalid.');
    }

    $map_cardboard_indexes[$pickup_pos[0]][$pickup_pos[1]] = -1; // マップから段ボールを削除
    unset($cardboard_index_maps[$pickup_cardboard_index]); // 段ボールのインデックスを削除
    foreach($human_cardboard_indexes as $human_cardboard_index) { // 荷物の上に載っている荷物を修正
        $cardboard_lists[$human_cardboard_index]['upper_weight'] += $cardboard_lists[$pickup_cardboard_index]['weight'];
    }
    $human_cardboard_indexes[] = $pickup_cardboard_index; // 人間が持っている段ボールのインデックスを追加

    return '1';
}

function dropdownCardboard($dropdown_pos): string {
    global $map_cardboard_indexes, $cardboard_index_maps, $human_cardboard_indexes, $cardboard_lists;

    if($dropdown_pos === [0, 0]) {
        $human_cardboard_indexes = []; // 人間が持っている段ボールを空にする
        return '';
    }

    if(count($human_cardboard_indexes) === 0) {
        throw new Exception('Drop cardboard indexes is empty.');
    }

    $dropdown_cardboard_index = array_pop($human_cardboard_indexes); // 人間が持っている段ボールのインデックスを削除
    $map_cardboard_indexes[$dropdown_pos[0]][$dropdown_pos[1]] = $dropdown_cardboard_index; // マップに段ボールを追加
    $cardboard_index_maps[$dropdown_cardboard_index] = [$dropdown_pos[0], $dropdown_pos[1]]; // 段ボールのインデックスを追加
    foreach ($human_cardboard_indexes as $human_cardboard_index) { // 荷物の上に載っている荷物を修正
        $cardboard_lists[$human_cardboard_index]['upper_weight'] -= $cardboard_lists[$dropdown_cardboard_index]['weight'];
    }

    return '2';
}


/*
 * アクション移動数がスコアの本質
 */
function calculateScore(int $n, int $action2_cnt, int $cardboard_remain_cnt): int {
    if( $cardboard_remain_cnt > 0) {
        return $n ** 2 - $cardboard_remain_cnt;
    } else {
        return $n ** 2 - 2 * $n ** 3 - $action2_cnt;
    }
}

function calculateDurabilityLos(array $start_cardboards, array $a_pos, array $pickup_cardboards, array $pickup_pos, array $b_pos): int {
    $start_to_pickup_los = distance($a_pos, $pickup_pos) * $start_cardboards['upper_weight'];
    $pickup_to_goal_los = distance($pickup_pos, $b_pos) * ($start_cardboards['upper_weight'] + $pickup_cardboards['weight']);
    return $start_to_pickup_los + $pickup_to_goal_los;
}

/**
 * マンハッタン距離
 */
function distance(array $a_pos, array $b_pos): int {
    $x1 = $a_pos[0];
    $y1 = $a_pos[1];
    $x2 = $b_pos[0];
    $y2 = $b_pos[1];
    return abs($x1 - $x2) + abs($y1 - $y2);
}

