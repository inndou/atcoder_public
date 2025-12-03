<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ok = array_sum($ls) + $n;
$ng = 0;
while($ok - $ng > 1) {
    $mid = intdiv(($ok + $ng), 2);
    if(calcHeightFromWidth($mid) <= $m) {
        $ok = $mid;
    } else {
        $ng = $mid;
    }
}

echo $ok . PHP_EOL;



function calcHeightFromWidth($w) {
    global $n, $ls;
    $line_char_num = 0;
    $height = 1;
    for($i = 0; $i < $n; $i++) {
        if($ls[$i] > $w) {
            return PHP_INT_MAX;
        }

        if($i === 0) {
            $line_char_num = $ls[$i];
        } else {
            if($line_char_num + $ls[$i] + 1 <= $w) {
                // 追加できる
                $line_char_num += $ls[$i] + 1;
            } else {
                // 新しい行を作る
                $height++;
                if($ls[$i] > $w) {
                    return PHP_INT_MAX;
                }
                $line_char_num = $ls[$i];
            }
        }
    }

    return $height;
}




//// 最小
//$min_width = floor((array_sum($ls) + $n - $m) / $m);
//// 最大は無限
//
//// TODO ニブタン？
//for($i = 0; $i < $n; $i++) {
//	$width = $min_width + $i;
//
//	$sum = 0;
//	$line = 1;
//	for($j = 0;$i < $n; $j++) {
//		if($sum === 0) {
//			$candidate = $ls[$j];
//		} else {
//			$candidate = $ls[$j] + 1;
//		}
//		if($sum + $candidate <= $width) {
//			$sum += $candidate;
//		} else { // 初期化
//			$sum = $ls[$j];
//			$line++;
//		}
//		if($line > $m) {
//			break;
//		}
//
//		if(isset($ls[$j + 1]) === false) {
//			echo $width . PHP_EOL;
//			exit;
//		}
//	}
//}

// TODO 20251015 単調減少の場合の二分探索・一つの単語で超える場合の処理

