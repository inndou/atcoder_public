<?php

// TODO 関数分割
// TODO レーベンシュタイン距離

[$n, $t_dash] = fscanf(STDIN, "%d %s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$ss = [];
for($i = 0; $i < $n; $i++) {
    $ss[] = trim(fgets(STDIN));
}

// s == t_dash
$anss = [];
for($i = 0; $i < count($ss); $i++) {
    // s == t_dash
    if(isEqual($ss[$i], $t_dash)) {
        $anss[] = $i + 1;
        continue;
    }

    // s + 1文字 == t_dash
    // s - 1文字 == t_dash
    if(isEqualAddOneChar($ss[$i], $t_dash)) {
        $anss[] = $i + 1;
        continue;
    }
    if(isEqualAddOneChar($t_dash, $ss[$i])) {
        $anss[] = $i + 1;
        continue;
    }

    // s 一文字違い == t_dash
    if(isEqualDiffOneChar($ss[$i], $t_dash)) {
        $anss[] = $i + 1;
    }
}

echo count($anss) . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;

function isEqual($x, $y): bool {
    if(strlen($x) !== strlen($y)) {
        return false;
    }

    $is_equal = true;
    for($j = 0; $j < strlen($x); $j++) {
        if($x[$j] !== $y[$j]) {
            $is_equal = false;
            break;
        }
    }
    return $is_equal;
}

function isEqualAddOneChar($x, $y): bool {
    if(strlen($x) !== strlen($y) + 1) {
        return false;
    }

    // $xの方が長い
    $k = 0;
    $is_equal = true;
    for($j = 0; $j < strlen($x); $j++) {
        if(isset($y[$k]) === false) {
            break; // 末尾がない場合、ok
        }
        if($x[$j] !== $y[$k]) {
            $k--;
            if($j - $k >= 2) {
                $is_equal = false;
                break;
            }
        }
        $k++;
    }
    return $is_equal;
}

function isEqualDiffOneChar($x, $y): bool {
    if(strlen($x) !== strlen($y)) {
        return false;
    }

    $is_equal = true;
    $diff_count = 0;
    for($j = 0; $j < strlen($x); $j++) {
        if($x[$j] !== $y[$j]) {
            $diff_count++;
            if($diff_count >= 2) {
                $is_equal = false;
                break;
            }
        }
    }
    return $is_equal;
}



//echo count($anss) . PHP_EOL;
//echo implode(' ', $anss) . PHP_EOL;



//function calcDistance($s, $t) {
//    $dps = array_fill(0, strlen($s) + 1, array_fill(0, strlen($t) + 1, 0));
//    for ($i = 1; $i <= strlen($s); $i++) {
//        $dps[$i][0] = $i;
//    }
//    for ($j = 1; $j <= strlen($t); $j++) {
//        $dps[0][$j] = $j;
//    }
//    for($i = 1; $i <= strlen($s); $i++) {
//        for($j = 1; $j <= strlen($t); $j++) {
//            if($s[$i - 1] === $t[$j - 1]) {
//                $dps[$i][$j] = $dps[$i - 1][$j - 1];
//            } else {
//                $dps[$i][$j] = min(
//                    $dps[$i - 1][$j] + 1,
//                    $dps[$i][$j - 1] + 1,
//                    $dps[$i - 1][$j - 1] + 1
//                );
//            }
//        }
//    }
//
//    return $dps[strlen($s)][strlen($t)];
//}


//$t_dash_len = strlen($t_dash);
//$anss = [];
//for($j = 0; $j < $n; $j++) {
//	$s = trim(fgets(STDIN));
//	$s_len = strlen($s);
//
//	$count = 0;
//	if($s_len === $t_dash_len - 1) { // 一つ少ない
//		$skip_count = 0;
//		for($i = 0; $i < $s_len + 1; $i++) {
//			if(isset($s[$count]) === true && $s[$count] === $t_dash[$i]) {
//				$count++;
//			} else {
//				$skip_count++;
//			}
//			if($skip_count >= 2) {
//				continue 2;
//			}
//		}
//	} else if($s_len === $t_dash_len) {
//		$diff_count = 0;
//		for($i = 0; $i < $s_len; $i++) {
//			if ($s[$count] === $t_dash[$i]) {
//				$count++;
//			} else {
//				$count++;
//				$diff_count++;
//			}
//			if($diff_count >= 2) {
//				continue 2;
//			}
//		}
//	} else if($s_len === $t_dash_len + 1) {
//		$skip_count = 0;
//		for($i = 0; $i < $s_len; $i++) {
//			if (isset($t_dash[$count]) && $s[$i] === $t_dash[$count]) {
//				$count++;
//			} else {
//				$skip_count++;
//			}
//			if($skip_count >= 2) {
//				continue 2;
//			}
//		}
//	} else {
//		continue;
//	}
//
//	$anss[] = $j + 1;
//}
//
//echo count($anss) . PHP_EOL;
//echo implode(' ', $anss) . PHP_EOL;
