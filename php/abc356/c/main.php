<?php

[$n, $m, $k] = fscanf(STDIN, "%d %d %d");

$cars = [];
while ($stdin = trim(fgets(STDIN))) {
    $stdins = explode(" ", $stdin);
    $c = $stdins[0];
    $as = array_slice($stdins, 1, count($stdins) - 2);
    $as = array_flip($as);
    $r = $stdins[count($stdins) - 1];
    $cars[] = [$c, $as, $r];
}

$ans = 0;
dfs(0, []);
echo $ans . PHP_EOL;

function dfs($key_num, array $key_selected) {
    global $n, $m, $visiteds, $cars, $inversion;

    // 再帰完了条件
    if($key_num > $n) {
        return;
    }
    if(count($key_selected) === $visiteds) {
        for($i = 0; $i < $m; $i++) {
            [$c, $as, $r] = $cars[$i];
            if($r === 'o') {
                for($j = 0; $j < $visiteds; $j++) {
                    $key_select = $key_selected[$j];
                    if(isset($as[$key_select + 1]) === false) return; // 鍵なし
                }
            } else {
                $has_all_key = true;
                for($j = 0; $j < $visiteds; $j++) {
                    $key_select = $key_selected[$j];
                    if(isset($as[$key_select + 1]) === false) $has_all_key = false;
                }
                if($has_all_key === true) { // すべての鍵あり
                    return;
                }
            }
        }

        $inversion++;
        return;
    }

    // 使用あり
    dfs($key_num + 1, array_merge($key_selected, [$key_num]));

    // 使用なし
    dfs($key_num + 1, $key_selected);

}









//$crass = [];
//while ($stdin = trim(fgets(STDIN))) {
//    $stdins = explode(" ", $stdin);
//    $c = $stdins[0];
//    $r = $stdins[count($stdins) - 1];
//    $as = array_slice($stdins, 1, $c);
//    $as_bit = 0;
//    foreach ($as as $a) {
//        $as_bit += (1 << ($a - 1));
//    }
//    $crass[] = [$c, $r, $as, $as_bit];
//}
//
//$candidates = [];
//for($i = 0; $i < 1 << $n; $i++) {
//    $bit_search = decbin($i);
//    if(substr_count($bit_search, '1') !== $k) continue;
//    $candidates[$i] = true;
//}
//
//// 除外する数値(o)
//for($i = 0; $i < $m; $i++) {
//    $as = $crass[$i][2];
//    $as_bit = $crass[$i][3];
//    $r = $crass[$i][1];
//    if($r === 'o') {
//        foreach ($candidates as $candidate => $bool) {
//            for($i = 1; $i <= $n; $i++) {
//                // $asに含まれない値を$candidateが持つ場合、除外
//                if(($as_bit & (1 << ($i - 1))) === 0) {
//                    if(($candidate & (1 << ($i - 1))) > 0) {
//                        $candidates[$candidate] = false;
//                    }
//                }
//            }
//        }
//    }
//}
//
//// 候補(x)
//for($i = 0; $i < 1 << $n; $i++) {
//    $bit_search = decbin($i);
//    if(substr_count($bit_search, '1') !== $k) continue;
//
//    for($j = 0; $j < $m; $j++) {
//        $as_bit = $crass[$j][3];
//        $r = $crass[$j][1];
//        if(substr_count(decbin($as_bit & $i), '1') === $k) {
//            if($r === 'o') {
//                // 候補に入れたままでok
//            } else if($r === 'x') {
//                // 候補から除外
//                $candidates[$i] = false;
//            }
//        }
//    }
//}
//
//$ans = 0;
//foreach ($candidates as $candidate) {
//    if($candidate === true) $ans++;
//}
//echo $ans . PHP_EOL;
//
//
//
//
//
//
////$cars = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$stdins = explode(" ", $stdin);
////	$c = array_shift($stdins);
////	$r = array_pop($stdins);
////	$as = array_values($stdins);
////
////	$a_bit = '';
////	for($i_bit = 1; $i_bit <= $n; $i_bit++) {
////		if(in_array($i_bit, $as) === true) {
////			$a_bit .= '1';
////		} else {
////			$a_bit .= '0';
////		}
////	}
////
////	$cars[] = [
////		'c' => $c,
////		'as' => $as,
////		'a' => bindec($a_bit),
////		'r' => $r
////	];
////}
////
////$key_bit_max = 1 << $n;
////
////$ans = 0;
////for($i_bit = 0; $i_bit < $key_bit_max; $i_bit++){ // 正解のキーの全パターンのループ
////	for($j = 0; $j < $m; $j++) { // 試行回数のループ
////		$a_bit = $cars[$j]['a'];
////		$r = $cars[$j]['r'];
////
////		if(substr_count(decbin($i_bit & $a_bit), '1') >= $k) { // 正解が必要数あり
////			if($r !== 'o') {
////				continue 2;
////			}
////		} else {
////			if ($r !== 'x') {
////				continue 2;
////			}
////		}
////	}
////
////	$ans++;
////}
////
////echo $ans . PHP_EOL;
////
////
////
////
////
////
//////$maps = array_fill(0, $n, 0);
//////
//////$maps = [];
//////while ($stdin = trim(fgets(STDIN))) {
//////	$maps[] = explode(' ', $stdin);
//////}
//////
//////$possibles = array_fill(0, $n, 0);
//////// まずは0のみを考える
//////foreach ($maps as $map_values) {
//////	$c = array_shift($map_values);
//////	$r = array_pop($map_values);
//////	$as = $map_values;
//////	if($r === 'o') {
//////		$tmp = range(0, $n - 1);
//////		foreach ($as as $key => $a) {
//////			unset($tmp[$a - 1]);
//////		}
//////
//////		// 残ったものは可能性が0
//////		foreach ($tmp as $tmp_value) {
//////			if(isset($possibles[$tmp_value]) === true) {
//////				unset($possibles[$tmp_value]);
//////			}
//////		}
//////	}
//////}
//////
//////
//////// まずはxのみを考える
//////$confirms = [];
//////foreach ($maps as $map_values) {
//////	$c = array_shift($map_values);
//////	$r = array_pop($map_values);
//////	$as = $map_values;
//////	if($r === 'x') {
//////		// あるものを除く
//////		$dist_tmps = $possibles;
//////		foreach ($as as $key => $a) {
//////			if(isset($dist_tmps[$a - 1]) === true) {
//////				unset($dist_tmps[$a - 1]);
//////			}
//////		}
//////
//////		if(count($dist_tmps) === 1) {
//////			$confirm = key($dist_tmps);
//////
//////			$confirms[] = $confirm;
//////			if(isset($possibles[$confirm]) === true) {
//////				unset($possibles[$confirm]);
//////			}
//////		}
//////	}
//////}
//////
//////
//////$confirm_count = count($confirms);
//////$possible_count = count($possibles);
//////
//////if($possible_count < $k - $confirm_count) {
//////	echo 0 . PHP_EOL;
//////	exit;
//////}
//////$p_fact = gmp_fact($possible_count);
//////$n_fact = gmp_fact($k - $confirm_count);
//////$n_p_fact = gmp_fact($possible_count - ($k - $confirm_count));
//////$ans = gmp_div($p_fact, gmp_mul($n_fact, $n_p_fact));
//////
//////echo $ans . PHP_EOL;
//////
