<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
while (count($as) < $n && ($stdin = fgets(STDIN)) !== false) {
    $stdin = trim($stdin);
    if ($stdin === '') {
        continue;
    }
    $as[] = array_map('intval', explode(' ', $stdin));
}

$ys = [1, 0, -1, 0, 1, -1, -1, 1];
$xs = [0, 1, 0, -1, 1, 1, -1, -1];

// ------------------------------------------------------------
// 完走保証用の目標順（列ジグザグ）を作る
// 0列 下
// 1列 上
// 2列 下
// ...
// ------------------------------------------------------------
$targetRoute = [];
$targetPos = array_fill(0, $n, array_fill(0, $n, -1));

$idx = 0;
for ($x = 0; $x < $n; $x++) {
    if (($x & 1) === 0) {
        for ($y = 0; $y < $n; $y++) {
            $targetRoute[] = [$y, $x];
            $targetPos[$y][$x] = $idx;
            $idx++;
        }
    } else {
        for ($y = $n - 1; $y >= 0; $y--) {
            $targetRoute[] = [$y, $x];
            $targetPos[$y][$x] = $idx;
            $idx++;
        }
    }
}

// ------------------------------------------------------------
// 「今いるマスから、未訪問の隣接マスを1つ選んで進む」形式で
// 目標順どおりに辿る
// ------------------------------------------------------------
$visiteds = array_fill(0, $n, array_fill(0, $n, false));
$routes = [];

// 開始地点は targetRoute[0]
[$curY, $curX] = $targetRoute[0];
$visiteds[$curY][$curX] = true;
$routes[] = [$curY, $curX];

for ($step = 1; $step < $n * $n; $step++) {
    [$wantY, $wantX] = $targetRoute[$step];

    $found = false;

    // 今いる位置から未訪問の隣接マスを見て、
    // 目標順の次マスを選ぶ
    for ($dir = 0; $dir < 8; $dir++) {
        $ny = $curY + $ys[$dir];
        $nx = $curX + $xs[$dir];

        if ($ny < 0 || $ny >= $n || $nx < 0 || $nx >= $n) {
            continue;
        }
        if ($visiteds[$ny][$nx]) {
            continue;
        }

        if ($ny === $wantY && $nx === $wantX) {
            $curY = $ny;
            $curX = $nx;
            $visiteds[$curY][$curX] = true;
            $routes[] = [$curY, $curX];
            $found = true;
            break;
        }
    }

    // 本来ここには来ないはずだが、保険として
    if (!$found) {
        $bestY = -1;
        $bestX = -1;
        $bestOrder = PHP_INT_MAX;

        for ($dir = 0; $dir < 8; $dir++) {
            $ny = $curY + $ys[$dir];
            $nx = $curX + $xs[$dir];

            if ($ny < 0 || $ny >= $n || $nx < 0 || $nx >= $n) {
                continue;
            }
            if ($visiteds[$ny][$nx]) {
                continue;
            }

            if ($targetPos[$ny][$nx] < $bestOrder) {
                $bestOrder = $targetPos[$ny][$nx];
                $bestY = $ny;
                $bestX = $nx;
            }
        }

        if ($bestY === -1) {
            // ここに来たらロジック破綻
            fwrite(STDERR, "No next move found at step={$step}\n");
            exit(1);
        }

        $curY = $bestY;
        $curX = $bestX;
        $visiteds[$curY][$curX] = true;
        $routes[] = [$curY, $curX];
    }
}

// ------------------------------------------------------------
// 出力
// ------------------------------------------------------------
foreach ($routes as [$y, $x]) {
    echo $y . ' ' . $x . PHP_EOL;
}