<?php

[$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");

$x_shift = 0;
if($a < 0) {
    $x_shift = intdiv(abs($a) + 3, 4) * 4;
}
$y_shift = 0;
if($b < 0) {
    $y_shift = intdiv(abs($b) + 1, 2) * 2;
}
$a += $x_shift;
$b += $y_shift;
$c += $x_shift;
$d += $y_shift;
echo "{$a} {$b} {$c} {$d}" . PHP_EOL;

$right_top = calculateFromOrigin($c, $d);
$left_bottom = calculateFromOrigin($a, $b);
$left_top = calculateFromOrigin($a, $d);
$right_button = calculateFromOrigin($c, $b);

echo ($right_top - $left_top - $right_button + $left_bottom) . PHP_EOL;


function calculateFromOrigin($x, $y): int {
    // 4 * 2の長方形ブロック
    $area = 0;
    $width_block = intdiv($x, 4);
    $height_block = intdiv($y, 2);
    $area += $width_block * $height_block * 4;

    // 残り(横)
    $width_rest = $x % 4;
    $height_rest = $y % 2;

    // 残り(横) 3パタン
    if($width_rest == 1) {
        $area += $height_block * (3 / 2);
    } else if($width_rest == 2) {
        $area += $height_block * (3);
    } else if($width_rest == 3) {
        $area += $height_block * (7 / 2);
    }

    // 残り(縦) 1パターン
    if($height_rest == 1) {
        $area += $width_block * 2;
    }

    // 残り(斜め) 3パターン
    if($height_rest == 1) {
        if ($width_rest == 1) {
            $area += 1;
        } else if ($width_rest == 2) {
            $area += (3 / 2);
        } else if ($width_rest == 3) {
            $area += (3 / 2);
        }
    }
    return $area * 2;
}


// TODO 20251010 cdが原点を超えるようにずらしてすべて右上に持ってくる/calculateFromOrigin内部で4パターン/calculateFromOrigin外部で4パターン
// TODO calculateFromOrigin 内部を末尾で2倍するのではなく、内部ですべて2倍して分数をなくす

//// 圧縮する部分の面積
//$additional_ans = intdiv($c - $a, 4) * intdiv($d - $b, 2) * 4;
//
//// 範囲の圧縮
//if($c - $a >= 4 && $d - $b >= 2) {
//	$c = $a + ($c - $a) % 4;
//	$d = $b + ($d - $b) % 2;
//}
//
//$ans = 0;
//for($i = $a; $i < $c; $i++) {
//	for($j = $b; $j < $d; $j++) {
//		$x = $i % 4;
//		$y = $j % 2;
//		switch ($x) {
//			case 0:
//				switch ($y) {
//					case 0:
//						$ans += 1;
//						break;
//					case 1:
//					case -1:
//						$ans += 0.5;
//						break;
//				}
//				break;
//			case 1:
//			case -3:
//				switch ($y) {
//					case 0:
//						$ans += 0.5;
//						break;
//					case 1:
//					case -1:
//						$ans += 1;
//						break;
//				}
//				break;
//			case 2:
//			case -2:
//				switch ($y) {
//					case 0:
//						$ans += 0;
//						break;
//					case 1:
//					case -1:
//						$ans += 0.5;
//						break;
//				}
//				break;
//			case 3:
//			case -1:
//				switch ($y) {
//					case 0:
//						$ans += 0.5;
//						break;
//					case 1:
//					case -1:
//						$ans += 0;
//						break;
//				}
//				break;
//		}
//	}
//}
//
//echo ($ans + $additional_ans) * 2 . PHP_EOL;
//
