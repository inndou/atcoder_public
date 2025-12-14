<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l, $t, $d] = fscanf(STDIN, "%d %d %d %d");
$apple_increase_rates = array_map('intval', explode(' ', trim(fgets(STDIN))));
$machine_power_costs[] = [];
for($i = 0; $i < $l; $i++) {
    $cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
    for($j = 0; $j < $n; $j++) {
        $machine_power_costs[$i][$j] = $cs[$j];
    }
}
$machine_nums = array_fill(0, $l, array_fill(0, $n, 1));
$machine_powers = array_fill(0, $l, array_fill(0, $n, 0));

/*
 * $n : ID数(10)
 * $l : レベル数(4)
 * $t : ターン数(500)
 * $k : 初期リンゴ
 * $apple_increase_rates(A): ID毎のリンゴの生産能力(リンゴ限定)
 * $costs(C): ID/レベル毎のリンゴの購入コスト
 * $machine_nums(B): ID/レベル毎の所持台数
 * $machine_powers(P): ID/レベル毎のリンゴ/機械の生産能力
 */

$apple = 1;

$current_turn = 0;
for ($i = 0; $i < $t; $i++) {
    $current_turn = $i;
    [$level, $id] = selectEmpowerMachine();

    if ($level === -1 && $id === -1) {
        echo -1 . PHP_EOL;
    } else {
        addMachinePower($level, $id);
        echo $level . ' ' . $id . PHP_EOL;
    }



    // ターン終了時の処理
    for($level = 0; $level < $l; $level++) {
        for($id = 0; $id < $n; $id++) {
            $apple += addApple($level, $id);
            addMachineNum($level, $id);
        }
    }

//    echo $apple . PHP_EOL;
}
function selectEmpowerMachine(): array {
    global $l, $n, $apple, $t, $current_turn;
    global $machine_nums, $machine_powers, $machine_power_costs, $apple_increase_rates;

    $remain = $t - $current_turn;
    if ($remain <= 0) {
        return [-1, -1];
    }

    $best_level = -1;
    $best_id = -1;
    $best_score = 0.0; // gain/cost の最大値

    // ---- Level 0 の評価 ----
    for ($j = 0; $j < $n; $j++) {
        $level = 0;
        $cost = $machine_power_costs[$level][$j] * ($machine_powers[$level][$j] + 1);
        if ($cost > $apple) continue;  // 買えない

        $B0 = $machine_nums[0][$j];
        if ($B0 <= 0) continue;

        // ΔS0 = A_j * B0 * R
        $deltaS = $apple_increase_rates[$j] * $B0 * $remain;
        $gain = $deltaS - $cost;
        if ($gain <= 0) continue;  // 回収できないなら無視

        $score = $gain / $cost;
        if ($score > $best_score) {
            $best_score = $score;
            $best_level = $level;
            $best_id = $j;
        }
    }

    // ---- Level 1 の評価 ----
    if ($l >= 2) {
        for ($j = 0; $j < $n; $j++) {
            $level = 1;
            $cost = $machine_power_costs[$level][$j] * ($machine_powers[$level][$j] + 1);
            if ($cost > $apple) continue;

            $B1 = $machine_nums[1][$j];
            $P0 = $machine_powers[0][$j];
            if ($B1 <= 0 || $P0 <= 0) continue;

            // ΔS1 = A_j * P0 * B1 * R(R+1)/2
            $deltaS = $apple_increase_rates[$j] * $P0 * $B1 * ($remain * ($remain + 1) / 2);
            $gain = $deltaS - $cost;
            if ($gain <= 0) continue;

            $score = $gain / $cost;
            if ($score > $best_score) {
                $best_score = $score;
                $best_level = $level;
                $best_id = $j;
            }
        }
    }

    if ($best_level === -1) {
        // どの強化も残りターンで回収できなさそう or そもそも買えない
        return [-1, -1];
    }

    return [$best_level, $best_id];
}




function calcMachinePowerCost(int $level, int $id): int {
    global $machine_power_costs, $machine_powers;
    return $machine_power_costs[$level][$id] * ($machine_powers[$level][$id] + 1);
}

// 4パターンの処理の実装
function addMachinePower(int $level, int $id): void {
    global $apple, $machine_power_costs, $machine_powers;
    $cost = calcMachinePowerCost($level, $id);
    $apple -= $cost;
    $machine_powers[$level][$id]++;
}
// nothing

function addApple(int $level, int $id): int {
    global $apple_increase_rates, $machine_nums, $machine_powers;
    if($level === 0) {
        return $apple_increase_rates[$id] * $machine_nums[$level][$id] * $machine_powers[$level][$id];
    }

    return 0;
}
function addMachineNum(int $level, int $id): void {
    if($level === 0) {
        return;
    }
    global $machine_nums, $machine_powers;
    $machine_nums[$level - 1][$id] += $machine_nums[$level][$id] * $machine_powers[$level][$id];
}























































