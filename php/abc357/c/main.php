<?php

[$n] = fscanf(STDIN, "%d");


$map = array_fill(0, $n, array_fill(0, $n, 0));

$char = dfs(0, 0, $n);
function dfs(int $y, int $x, int $depth): string {
    $length = 3 ** $depth;
    $tile_center_from = intdiv($length, 3);
    $tile_center_to = $tile_center_from * 2;

    // 再帰完了条件
    if(
        $tile_center_from <= $y && $y < $tile_center_to
        && $tile_center_from <= $x && $x < $tile_center_to
    ) {
        return '.';
    }
    if($depth === 0) {
        return '#';
    }

    return dfs($y % (3 ** ($depth - 1)), $x % (3 ** ($depth - 1)), $depth - 1);
}


for($i = 0; $i < 3 ** $n; $i++) {
    for($j = 0; $j < 3 ** $n; $j++) {
        echo dfs($i, $j, $n);
    }
    echo PHP_EOL;
}









//function generate_carpet($level, $x, $y, $size) {
//	// ベースケース: レベル0の場合
//	if ($level == 0) {
//		echo '#';
//		return;
//	}
//
//	$new_size = $size / 3; // サイズを3で割って新しいサイズ
//	$x_position = intdiv($x, $new_size); // 古いサイズを新しいサイズで分割したどのブロックに該当するか 9 * 9の場所
//	$y_position = intdiv($y, $new_size);
//
//	// 中央のブロックをチェック
//	if ($x_position == 1 && $y_position == 1) {
//		echo '.';
//	} else {
//		// 再帰的に次のレベルのカーペットを生成
//		generate_carpet($level - 1, $x % $new_size, $y % $new_size, $new_size);
//	}
//}
//
//
//// 3^Nのサイズを計算
//$size = pow(3, $n);
//
//// カーペットを生成し出力
//for ($i = 0; $i < $size; $i++) {
//	for ($j = 0; $j < $size; $j++) {
//		generate_carpet($n, $i, $j, $size);
//	}
//	echo PHP_EOL;
//}


//
////
////
////$memo = [];
////function carpet($n) {
////	global $memo;
////	// 再帰完了条件
////	if($n === 0) {
////		return '#';
////	}
////
////	$maps = [];
////	for($i = 0; $i < 3; $i++) {
////		for($j = 0; $j < 3; $j++) {
////			if($i === 1 && $j === 1) {
////				if($n === 1) {
////					$maps[$i][$j] = '.';
////				} else {
////					$maps[$i][$j] = array_fill(0, 2*$n-1, array_fill(0, 2*$n-1, '.'));
////				}
////			} else {
////				if(isset($memo[$n - 1]) === true) {
////					$maps[$i][$j] = $memo[$n - 1];
////				} else {
////					$memo[$n - 1] = carpet($n - 1);
////					$maps[$i][$j] = $memo[$n - 1];
////				}
////			}
////		}
////	}
////
////	return $maps;
////}
//
//
