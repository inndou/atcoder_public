<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $r, $c] = fscanf(STDIN, "%d %d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grid = [];
$humans = [$r, $c];
$fires = [0, 0];
// 着火
[$fire_r, $fire_c]  = $fires;
$grid[$fire_r] ??= [];
$grid[$fire_r][$fire_c] = true;

[$human_r, $human_c]  = $humans;

for($i = 0; $i < $n; $i++) {
    $direction = $s[$i];

    // 移動
    if($direction === 'N') {
        $humans = [$human_r + 1, $human_c];
        $fires = [$fire_r + 1, $fire_c];
    } elseif($direction === 'S') {
        $humans = [$human_r - 1, $human_c];
        $fires = [$fire_r - 1, $fire_c];
    } elseif($direction === 'E') {
        $humans = [$human_r, $human_c - 1];
        $fires = [$fire_r, $fire_c - 1];
    } elseif($direction === 'W') {
        $humans = [$human_r, $human_c + 1];
        $fires = [$fire_r, $fire_c + 1];
    }

    // 着火
    [$fire_r, $fire_c]  = $fires;
    $grid[$fire_r] ??= [];
    $grid[$fire_r][$fire_c] = true;

    // 判定
    [$human_r, $human_c]  = $humans;
    if(isset($grid[$human_r][$human_c])) {
        echo '1';
    } else {
        echo '0';
    }
}
echo PHP_EOL;

