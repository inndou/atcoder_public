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

for ($i = 0; $i < $t; $i++) {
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
    global $l, $n, $apple;
    $hasMachine = false;
    for($level = 0; $level < $l; $level++) {
        for($id = 0; $id < $n; $id++) {
            if($apple >= calcMachinePowerCost($level, $id)) {
                $hasMachine = true;
                break 2;
            }
        }
    }
    if(!$hasMachine) {
        return [-1, -1];
    }

    return [$level, $id];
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























































