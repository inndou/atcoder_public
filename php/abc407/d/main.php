<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
for ($i = 0; $i < $h; $i++) {
    $line = trim(fgets(STDIN));
    $grids[] = array_map('intval', explode(' ', $line));
}


$placeds = array_fill(0, $h, array_fill(0, $w, false));
$ans_max = PHP_INT_MIN;
dfs(0, 0, $placeds);
echo $ans_max . PHP_EOL;

function dfs(int $y, int $x, array $placeds): void {
    global $ans_max, $h, $w, $machine_power_costs;

    // 範囲外($x >= $w) → 次の行へ
    if($x >= $w) {
        dfs($y + 1, 0, $placeds);
        return;
    }

    // 範囲外($y >= $h) → 再帰完了条件
    if($y >= $h) {
        // 残りのマスの処理
        $ans = 0;
        for($i = 0; $i < $h; $i++) {
            for($j = 0; $j < $w; $j++) {
                if($placeds[$i][$j] === false) {
                    $ans ^= $machine_power_costs[$i][$j];
                }
            }
        }
        $ans_max = max($ans_max, $ans);
        return;
    }

    // 探索済み → 次の列へ
    if($placeds[$y][$x] === true) {
        dfs($y, $x + 1, $placeds);
        return;
    }



    // ドミノなし
    dfs($y, $x + 1, $placeds);

    // ドミノ横
    if($x <= $w - 2 && $placeds[$y][$x + 1] === false) { // 上から使用されていることがありうる
        $placed_tmps = $placeds;
        $placed_tmps[$y][$x] = true;
        $placed_tmps[$y][$x + 1] = true;
        dfs($y, $x + 2, $placed_tmps);
    }

    // ドミノ縦
    if($y <= $h - 2) {
        $placed_tmps = $placeds;
        $placed_tmps[$y][$x] = true;
        $placed_tmps[$y + 1][$x] = true;
        dfs($y, $x + 1, $placed_tmps);
    }
}

