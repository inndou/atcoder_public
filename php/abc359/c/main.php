<?php


[$sx, $sy] = fscanf(STDIN, "%d %d");
[$tx, $ty] = fscanf(STDIN, "%d %d");

$sx = alignLeft($sx, $sy);
$tx = alignLeft($tx, $ty);



function alignLeft(int $x, $y): int {
// 左に合わせる
    if($y % 2 === 0) {
        if($x % 2 === 0) {
            // 左
        } else {
            // 右
            $x--;
        }
    } else {
        if($x % 2 === 0) {
            // 右
            $x--;
        } else {
            // 左
        }
    }
    return $x;
}

$dist = abs($sy - $ty);
$h = abs($sy - $ty);
$w = abs($sx - $tx);
if($w > $h) {
    $dist += abs($w - $h) / 2;
}

echo $dist . PHP_EOL;

//// 原点に対象にすらす
//// x軸ずらし幅
//if($sx % 2 === 0) {
//    if ($sy % 2 === 0) {
//        $shift_x = -($sx + 1);
//    } else {
//        $shift_x = -$sx;
//    }
//} else {
//    if ($sy % 2 === 0) {
//        $shift_x = -$sx;
//    } else {
//        $shift_x = -($sx + 1);
//    }
//
//}
//// y軸ずらし幅
//$shift_y = -$sy;
//
//// ずらす
//$sx += $shift_x;
//$sy += $shift_y;
//$tx += $shift_x;
//$ty += $shift_y;
//
//// マイナスを第一象限に移動
//if($tx < 0) $tx = -$tx - 1;
//if($ty < 0) $ty = -$ty - 1;
//// TODO 第一象限への移動でタイルがずれる場合の修正
////echo "{$sx} :  {$sy}" . PHP_EOL;
////echo "{$tx} :  {$ty}" . PHP_EOL;
//
//$dist = 0;
//$dist = $ty - $sy;
//echo $dist . PHP_EOL;
//
////// yによる補正
////$sx = $sx + $sy * 0.5;
////$tx = $tx + $ty * 0.5;
////
////// 2ブロックにまたぐことによる修正
////if($sy % 2 == 0) {
////	$sx = intdiv($sx, 2);
////} else {
////	$sx = intdiv($sx + 1, 2);
////}
////if($ty % 2 == 0) {
////	$tx = intdiv($tx, 2);
////} else {
////	$tx = intdiv($tx + 1, 2);
////}
////
////$dist_x = abs($tx - $sx);
////$dist_y = abs($ty - $sy);
////
////echo number_format($dist_x + $dist_y, '0', '', '') . PHP_EOL;

// TODO 20251019 試みた方法は、原点対象で上下左右に等しくなるようにして、startを原点に移動。はみ出した部分は、1/2移動。これだけシンプルにしてもマイナス(第一象限への移動)の反転などかなり複雑になる
// TODO 左側に全部寄せる

