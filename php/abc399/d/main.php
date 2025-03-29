<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $a_pair_poss = [];
    for($pos = 0; $pos < $n * 2; $pos++) { // 初期化(並び替えも行われている)
        $a_pair_poss[$as[$pos]] ??= [];
        $a_pair_poss[$as[$pos]][] = $pos;
    }

    $ans = 0;
    for($pos = 0; $pos < $n * 2; $pos++) {
        if($pos % 2 === 0){
            // 探索する$aの決定
            $a = $as[$pos];
        } else {
            if($as[$pos] === $a) {
                continue; // ペアok
            }

            // 探索
            $a_to_change = $as[$pos]; // 変更すべき$a

            $pair_poss = $a_pair_poss[$a];
            $pair_pos = $pair_poss[1];

            // 入れ替え
            $as[$pos] = $a;
            $as[$pair_pos] = $a_to_change;

            $a_pair_poss[$a_to_change][0] = $pair_pos;
            sort($a_pair_poss[$a_to_change]);
            $a_pair_poss[$a][1] = $pos;

            $ans++;
        }
    }

    echo $ans . PHP_EOL;
}

