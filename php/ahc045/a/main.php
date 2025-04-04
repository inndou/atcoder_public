<?php

// $n 都市数
/*
 * $n 都市数
 * $m 都市のグループ数
 * $q クエリの最大
 * $l クエリを行える都市数の最大
 * $w 都市の座標の縦横幅の最大
 */
fscanf(STDIN, "%d %d %d %d %d", $n, $m, $q, $l, $w);

$gs = array_map('intval', explode(" ", trim(fgets(STDIN))));

$lxs = $rxs = $lys = $rys = [];
for ($i = 0; $i < $n; $i++) {
    fscanf(STDIN, "%d %d %d %d", $lx, $rx, $ly, $ry);
    $lxs[] = $lx;
    $rxs[] = $rx;
    $lys[] = $ly;
    $rys[] = $ry;
}

// 中心座標
$x_centers = [];
$y_centers = [];
for ($i = 0; $i < $n; $i++) {
    $x_centers[] = intval(($lxs[$i] + $rxs[$i]) / 2);
    $y_centers[] = intval(($lys[$i] + $rys[$i]) / 2);
}

// 都市を並び替え
$cities = range(0, $n - 1);
usort($cities, function ($i, $j) use ($x_centers, $y_centers) {
    if ($x_centers[$i] === $x_centers[$j]) {
        return $y_centers[$i] - $y_centers[$j];
    }
    return $x_centers[$i] - $x_centers[$j];
});

// グループ分け
$groups = [];
$start_idx = 0;
foreach ($gs as $g) {
    $groups[] = array_slice($cities, $start_idx, $g);
    $start_idx += $g;
}

// クエリからエッジの取得
$edges = [];
for ($k = 0; $k < $m; $k++) {
    $edges[$k] = array();
    for ($i = 0; $i < $gs[$k] - 1; $i += 2) {
        if ($i < $gs[$k] - 2) {
            // グループ内の部分配列を取得（3要素）
            $slice = array_slice($groups[$k], $i, 3);
            $ret = query($slice);  // query() は別途定義する必要があります
            // $ret が配列である前提でマージ
            $edges[$k] = array_merge($edges[$k], $ret);
        } else {
            // 最後の2要素のペア
            $edges[$k][] = array_slice($groups[$k], $i, 2);
        }
    }
}

// 結果の出力
answer($groups, $edges);  // answer() も別途定義する必要があります

