<?php

[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
[$t] = fscanf(STDIN, "%s");
//$grids = [];
//for($i = 0; $i < $h; ++$i) {
//    $grids[] = str_split(trim(fgets(STDIN)));
//}

$grids = [];
for($i = 0; $i < $h; ++$i) {
    $tmps = str_split(trim(fgets(STDIN)));
    foreach($tmps as $tmp) {
        $grids[] = $tmp;
    }

}
foreach ($grids as $key => $grid) {
    if($grid === '#') {
        $grids[$key] = false;
    } else {
        $grids[$key] = true;
    }
}

$steps = [
    'U' => -$w,
    'D' => +$w,
    'L' => -1,
    'R' => 1
];

$ans = 0;
$t_length = strlen($t);
for($i = 0; $i < $h * $w; ++$i) {
    $pos = $i;
    if ($grids[$pos] === false) {
        continue;
    }
    for ($j = 0; $j < $t_length; ++$j) {
        if ($grids[$pos + $steps[$t[$j]]] === true) {
            $pos += $steps[$t[$j]];
        } else {
            continue 2;
        }
    }
    $ans++;
}
echo $ans . PHP_EOL;


//$ans = 0;
//$paths = str_split($t);
//for($i = 1; $i < $h - 1; ++$i) {
//    for($j = 1; $j < $w - 1; ++$j) {
//        // 海
//        if($grids[$i][$j] === '#') {
//            continue;
//        }
//
//        $y = $i;
//        $x = $j;
//        for($k = 0; $k < $n; ++$k) {
//            if($paths[$k] === 'U') {
//                $y--;
//            } else if($paths[$k] === 'D') {
//                $y++;
//            } else if($paths[$k] === 'R') {
//                $x++;
//            } else if($paths[$k] === 'L') {
//                $x--;
//            }
//
//            // 海
//            if($grids[$y][$x] === '#') {
//                continue 2;
//            }
//        }
//        $ans++;
//
//    }
//}
//
//echo $ans . PHP_EOL;
//

//$maps = [];
//$count = 0;
//while ($stdin = trim(fgets(STDIN))) {
//	$map_tmps = str_split($stdin);
//	foreach($map_tmps as $map_tmp) {
//		if($map_tmp === '.') {
//			$maps[$count] = true;
//		}
//		$count++;
//	}
//}
//
//$progresses = [];
//foreach ($ts as $t) {
//	if($t === 'U') {
//		$progresses[] = -$w;
//	} else if($t === 'D') {
//		$progresses[] = $w;
//	} else if($t === 'L') {
//		$progresses[] = -1;
//	} else if($t === 'R') {
//		$progresses[] = 1;
//	}
//}
//
//$ans = 0;
//foreach ($maps as $key => $map_value) {
//	$is_success = true;
//	$step = $key;
//	foreach ($progresses as $progress) {
//		$step += $progress;
//		if(isset($maps[$step]) === false) {
//			$is_success = false;
//			break;
//		}
//	}
//	if($is_success === true) {
//		$ans++;
//	}
//}
//
//echo $ans . PHP_EOL;
//
////$arrays = [
////	'x' => ['U' => 0, 'D' => 0, 'L' => -1, 'R' => 1],
////	'y' => ['U' => -1, 'D' => 1, 'L' => 0, 'R' => 0],
////];
////
////$ans = 0;
////for($i = 0; $i < $h; $i++) {
////	for ($j = 0; $j < $w; $j++) {
////		$y = $i;
////		$x = $j;
////
////		// スタート
////		if($maps[$y][$x] === '#') {
////			continue;
////		}
////
////		// 移動先
////		$is_success = true;
////		foreach ($ts as $t) {
////			$y += $arrays['y'][$t];
////			$x += $arrays['x'][$t];
//////			if($t === 'U') {
//////				$y--;
//////			} else if($t === 'D') {
//////				$y++;
//////			} else if($t === 'L') {
//////				$x--;
//////			} else if($t === 'R') {
//////				$x++;
//////			}
////
////			// 画面確認
////			if($maps[$y][$x] === '#') {
////				$is_success = false;
////				break 1;
////			}
////		}
////
////		if($is_success === true) {
////			$ans++;
////		}
////	}
////}
////
////echo $ans . PHP_EOL;
//
//
//
//
//
////[$h, $w, $n] = iint(3);
////[$ts] = istr();
////[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
////$ts = str_split(trim(fgets(STDIN)));
////$maps = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$maps[] = str_split($stdin);
////}
//
////// 陸だけ抽出
////for ($i = 0; $i < $h; ++$i) {
////	[$x] = explode(' ', trim(fgets(STDIN)));
////	for ($j = 0; $j < $w; ++$j) {
////		$p = $i * $w + $j;
////		$s[$p] = $x[$j] == "." ? true : false;
////		if ($x[$j] == ".") $riku[] = $p;
////	}
////}
////
////// 移動方向を横方向の移動に限定
////$move = [];
////for ($k = 0; $k < $n; ++$k) {
////	if ($ts[$k] == "L") $move[] = -1;
////	else if ($ts[$k] == "R") $move[] = 1;
////	else if ($ts[$k] == "U") $move[] = -$w;
////	else $move[] = $w;
////}
////
////// 陸からのスタート・移動で、移動先が陸であるかを確認
////$ans = 0;
////foreach ($riku as $p) {
////	$ok = true;
////	foreach ($move as $m) {
////		$p += $m;
////		if (!$s[$p]) {
////			$ok = false;
////			break;
////		}
////	}
////	if ($ok) ++$ans;
////}
////echo $ans;
////
////
////
////
////
////$maps = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$maps[] = str_split($stdin);
////}
//
//
//
//
//
////// 一行のマップ
////$maps = [];
////for ($i = 0; $i < $h; $i++) {
////	[$S] = istr();
////	$maps = array_merge($maps, str_split($S));
////}
////
////
////
////$S = 0;
////$D = [];
////for ($i = 0; $i < $n; $i++) {
////	if ($ts[$i] === "U") {
////		$S -= $w;
////	} elseif ($ts[$i] === "D") {
////		$S += $w;
////	} elseif ($ts[$i] === "L") {
////		$S--;
////	} else {
////		$S++;
////	}
////	$D[$S] = true;
////}
////$ANS = 0;
////foreach ($maps as $ST => $V) {
////	if ($V === "#") {
////		continue;
////	}
////	foreach ($D as $move => $true) {
////		if ($maps[$ST + $move] === "#") {
////			continue 2;
////		}
////	}
////	$ANS++;
////
////}
////echo $ANS;
////
////
////
////
////
////function istr($N = 1)
////{
////	return fscanf(STDIN, str_repeat("%s", $N));
////}
//
//
//
//
//
//
//
//
//
//
//
//
//
