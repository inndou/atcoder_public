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
    if ($attack_queue->isEmpty()) {
        $best_pos = -1;
        $best_score = -INF;

        // 未開封があるかチェック
        $remain_cnt = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($chest_hards[$i] > 0) {
                $remain_cnt++;
//                $benefit = $weapon_conditions[$i] * max(0, max($weapon_chest_attacks[$i]) - 1);
                $attach_max  = max($weapon_chest_attacks[$i]);
                $overkill = 0.00 * max(0, $attach_max - min(140, array_sum(array_map(fn($h)=>max(0, $h), $chest_hards)) / max(1, $n)));
                $benefit = $weapon_conditions[$i] * max(0, $attach_max - 1 - $overkill);
                $score   = $benefit / max(1, $chest_hards[$i]);
                $score = $benefit / $chest_hards[$i];
                if ($score > $best_score) {
                    $best_score = $score;
                    $best_pos = $i;
                }
            }
        }

        if ($remain_cnt === 0) break;

        if ($best_pos !== -1) {
            while ($chest_hards[$best_pos] > 0) {
                $chest_hards[$best_pos]--;
                $actions[] = [-1, $best_pos];
            }
            // 武器を取る
            for ($j = 0; $j < $n; $j++) {
                // チェストと同じ武器番号
                insertAttachQueue($best_pos, $j, $weapon_chest_attacks[$best_pos][$j]);
            }
        }
    } else {
        [$weapon, $chest, $attack] = $attack_queue->extract();

        // 武器の耐久値が0なら取り除いて次へ
        if ($weapon_conditions[$weapon] <= 0) {
            continue;
        }

        // 宝箱の固さが0以下なら取り除いて次へ
        if ($chest_hards[$chest] <= 0) {
            continue;
        }

        // 現在の有効ダメージを再計算
        $remain = $chest_hards[$chest];
        $effective = min($attack, $remain);
        if ($effective <= 0) {
            continue;
        }

        // 攻撃
        $chest_hards[$chest] -= $attack;
        $weapon_conditions[$weapon]--;
        $actions[] = [$weapon, $chest];

        // 開いたら武器を取る
        if ($chest_hards[$chest] <= 0) {
            for ($j = 0; $j < $n; $j++) {
                // チェストと同じ武器番号
                insertAttachQueue($chest, $j, $weapon_chest_attacks[$chest][$j]);
            }
        } else {
            // まだ開いてないなら再度キューに入れる
            if ($weapon_conditions[$weapon] > 0) {
                insertAttachQueue($weapon, $chest, $attack);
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


function insertAttachQueue(int $weapon, int $chest, int $attack): void {
    global $chest_hards, $weapon_conditions, $attack_queue;
    $remain = $chest_hards[$chest];
    if ($remain > 0 && $weapon_conditions[$weapon] > 0) {
        $effective = min($attack, $remain);
////        if ($effective <= 1) {
////            // 手のほうが同等なのでスキップ
////        } else {
            $attack_queue->insert([$weapon, $chest, $attack], $effective);
//        }
    }
}















// TODO 20251019
// TODO 同じ武器で同じ宝箱を連打できるようにする
// TODO 箱から得られる攻撃力 / 宝箱の固さ = ROIを計算して高い順に攻撃するようにする