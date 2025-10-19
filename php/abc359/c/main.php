<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$sx, $sy] = fscanf(STDIN, "%d %d");
[$tx, $ty] = fscanf(STDIN, "%d %d");

// 全部第一象限に
$sx += 10 ** 17;
$sy += 10 ** 17;
$tx += 10 ** 17;
$ty += 10 ** 17;

// 原点に対象にすらす
// x軸ずらし幅
if($sx % 2 === 0) {
    if ($ty % 2 === 0) {
        $shift_x = -($sx + 1);
    } else {
        $shift_x = -$sx;
    }
} else {
    if ($ty % 2 === 0) {
        $shift_x = -$sx;
    } else {
        $shift_x = -($sx + 1);
    }

}
// y軸ずらし幅
$shift_y = -$sy;

// ずらす
$sx += $shift_x;
$sy += $shift_y;
$tx += $shift_x;
$ty += $shift_y;

// マイナスを第一象限に移動 // TODO この部分が怪しい(特にx軸)
if($tx < 0) $tx = -$tx - 1;
if($ty < 0) $ty = -$ty - 1;

//echo "{$sx} :  {$sy}" . PHP_EOL;
//echo "{$tx} :  {$ty}" . PHP_EOL;

$dist = 0;
$dist = $ty - $sy;
if($tx > $ty) $dist += $tx - $ty;
echo $dist . PHP_EOL;

//// yによる補正
//$sx = $sx + $sy * 0.5;
//$tx = $tx + $ty * 0.5;
//
//// 2ブロックにまたぐことによる修正
//if($sy % 2 == 0) {
//	$sx = intdiv($sx, 2);
//} else {
//	$sx = intdiv($sx + 1, 2);
//}
//if($ty % 2 == 0) {
//	$tx = intdiv($tx, 2);
//} else {
//	$tx = intdiv($tx + 1, 2);
//}
//
//$dist_x = abs($tx - $sx);
//$dist_y = abs($ty - $sy);
//
//echo number_format($dist_x + $dist_y, '0', '', '') . PHP_EOL;
