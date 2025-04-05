<?php

// $n 都市数
/*
 * $n 都市数
 * $m 都市のグループ数
 * $q クエリの最大
 * $l クエリを行える都市数の最大(未使用)
 * $w 都市の座標の縦横幅の最大
 */
fscanf(STDIN, "%d %d %d %d %d", $n, $m, $q, $l, $w);

// $ga グループ内の都市数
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

//// 都市を並び替え
///*
// * 並び替えることである程度近い順になることを期待
// */
$cities = range(0, $n - 1);
usort($cities, function ($i, $j) use ($x_centers, $y_centers) { // x順 → y順
//    // ユークリッド距離 x
//    return pow($x_centers[$i] - $y_centers[$i], 2) - pow($x_centers[$j] - $y_centers[$j], 2);
//    // コサイン類似度
//    return $x_centers[$i] / sqrt(pow($x_centers[$i], 2) + pow($y_centers[$i], 2)) - $x_centers[$j] / sqrt(pow($x_centers[$j], 2) + pow($y_centers[$j], 2));

    if ($x_centers[$i] === $x_centers[$j]) {
        return $y_centers[$i] - $y_centers[$j];
    }
    return $x_centers[$i] - $x_centers[$j];
});

//// 都市をグループ分け
//$groups = [];
//$start_idx = 0;
//foreach ($gs as $g) {
//    $groups[] = array_slice($cities, $start_idx, $g);
//    $start_idx += $g;
//}

$is_selected_cities = array_fill(0, $n, false);
$groups = [];
$group_count = 0;
foreach ($gs as $g) {
    // 基準となるcity
    for($i = 0; $i < $n; $i++) {
        $city_count = $cities[$i];
        if($is_selected_cities[$city_count] === false) {
            $initial_city_count = $city_count;
        }
    }

    // 基準となるcityを除く
    $is_selected_cities[$initial_city_count] = true;
    $groups[$group_count][] = $initial_city_count;

    $dists = [];
    for ($i = 0; $i < $n; $i++) {
        $city_count = $cities[$i];
        if($is_selected_cities[$city_count] === false) {
            $dists[$city_count] = sqrt(pow($x_centers[$initial_city_count] - $x_centers[$city_count], 2) + pow($y_centers[$initial_city_count] - $y_centers[$city_count], 2));
        }
    }

    asort($dists);
    $sorted_cities = array_keys($dists);
    for($i = 0; $i < $g - 1; $i++) {
        $is_selected_cities[$sorted_cities[$i]] = true;
        $groups[$group_count][] = $sorted_cities[$i];
    }
    $group_count++;
}


// クエリからエッジの取得
// TODO この部分が中心
$edges = [];
for ($k = 0; $k < $m; $k++) { // グループ毎
    $edges[$k] = [];
    for ($i = 0; $i < $gs[$k] - 1; $i += 2) { // グループ内の都市数毎
        if ($i < $gs[$k] - 2) { // 3要素とれる
            // グループ内の部分配列を取得（3要素）
            $city_3s = array_slice($groups[$k], $i, 3);
            $result_edges = query($city_3s);
            $edges[$k] = array_merge($edges[$k], $result_edges);
        } else {
            // 最後の2要素のペア
            $edges[$k][] = array_slice($groups[$k], $i, 2);
        }
    }
}

answer($groups, $edges);

function query(array $cs): array {
    // クエリ送信
    echo '? ' . count($cs) . ' ' . implode(' ', $cs) . PHP_EOL;
    flush();

    // クエリ受信
    $result_edges = [];
    $edge_number = count($cs) - 1;
    for ($i = 0; $i < $edge_number; $i++) {
        $result_edges[] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    }
    return $result_edges;
}

function answer(array $groups, array $edges): void {
    // 答えの送信
    echo '!' . PHP_EOL;
    foreach ($groups as $i => $group) {
        echo implode(' ', $group) . PHP_EOL;
        foreach ($edges[$i] as $edge_values) {
            echo implode(' ', $edge_values) . PHP_EOL;
        }
    }
}


