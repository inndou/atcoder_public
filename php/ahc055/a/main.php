<?php

// 宝箱の数 200
[$n] = fscanf(STDIN, "%d");
// 宝箱の固さ (100 ~ 500)
$chest_hards = array_map('intval', explode(' ', trim(fgets(STDIN))));
// 武器の耐久値(1 ~ 6)
$weapon_conditions = array_map('intval', explode(' ', trim(fgets(STDIN))));

// 武器($i)の攻撃力($j へ)(1 ~ 500)
$attack_queue = new SplPriorityQueue();
$weapon_chest_attacks = [];
for($i = 0; $i < $n; $i++) {
    $attacks = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $weapon_chest_attacks[] = $attacks;
}

$actions = [];
for($i = 0; $i < $n ** 2; $i++) {
    if($attack_queue->isEmpty()) {
        $chest_hard_sorteds = $chest_hards;
        asort($chest_hard_sorteds);
        $is_attacked = false;
        foreach($chest_hard_sorteds as $chest => $hard) {
            while ($hard > 0) {
                // 攻撃
                $chest_hards[$chest] -= 1;
                $actions[] = [-1, $chest];
                $hard--;
                $is_attacked = true;
            }

            if($is_attacked) {
                // 開いたら武器を取る
                for ($j = 0; $j < $n; $j++) {
                    // チェストと同じ武器番号
                    $attack_queue->insert([$chest, $j, $weapon_chest_attacks[$chest][$j]], $weapon_chest_attacks[$chest][$j]);
                }
                break;
            }
        }

        if($is_attacked === false) { //　全部開いた
            break;
        }
    } else {
        [$weapon, $chest, $attack] = $attack_queue->top();

        // 武器の耐久値が0なら取り除いて次へ
        if ($weapon_conditions[$weapon] <= 0) {
            $attack_queue->extract();
            continue;
        }

        // 宝箱の固さが0以下なら取り除いて次へ
        if ($chest_hards[$chest] <= 0) {
            $attack_queue->extract();
            continue;
        }

        // 攻撃
        $chest_hards[$chest] -= $attack;
        $weapon_conditions[$weapon]--;
        $actions[] = [$weapon, $chest];
        $attack_queue->extract();

        // 開いたら武器を取る
        if ($chest_hards[$chest] <= 0) {
            for ($j = 0; $j < $n; $j++) {
                // チェストと同じ武器番号
                $attack_queue->insert([$chest, $j, $weapon_chest_attacks[$chest][$j]], $weapon_chest_attacks[$chest][$j]);
            }
        }
    }
}

// 残りを素手で攻撃
for($i = 0; $i < $n; $i++) {
    while ($chest_hards[$i] > 0) {
        $chest_hards[$i] -= 1;
        $actions[] = [-1, $i];
    }
}


// 出力
for($i = 0; $i < count($actions); $i++) {
    [$weapon, $chest] = $actions[$i];
    echo $weapon . ' ' . $chest . PHP_EOL;
}

















// TODO 端数で足りなくなる可能性