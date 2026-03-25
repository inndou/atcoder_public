<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $s] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    [$s] = fscanf(STDIN, "%s");

    $char_pre = $s[0];
    $char_pick = '';
    $start_pos = -1;
    $end_pos = -1;
    for($j = 1; $j < $n; $j++) {
        $char_cur = $s[$j];
        if($start_pos < 0) { // 未開始
            if ($char_pre > $char_cur) {
                $start_pos = $j - 1;
                $char_pick = $s[$start_pos];
            }
        } else { // 開始済み
            if ($char_cur > $char_pick) {
                $end_pos = $j - 1;
                break;
            }
        }
        $char_pre = $char_cur;
    }

    if($start_pos < 0) {
        echo $s . PHP_EOL;
    } else {
        if($end_pos < 0) {
            $s_new = '';
            $s_new .= substr($s, 0, $start_pos);
            $s_new .= substr($s, $start_pos + 1);
            $s_new .= $s[$start_pos];
            echo $s_new . PHP_EOL;
        } else {
            $s_new = '';
            $s_new .= substr($s, 0, $start_pos);
            $s_new .= substr($s, $start_pos + 1, $end_pos - $start_pos);
            $s_new .= $s[$start_pos];
            $s_new .= substr($s,  $end_pos + 1);
            echo $s_new . PHP_EOL;
        }
    }
}




//for($i = 0; $i < $t; $i++) {
//    [$n] = fscanf(STDIN, "%d");
//    [$s] = fscanf(STDIN, "%s");
//
//    if($n === 1) {
//        echo $s . PHP_EOL;
//        continue;
//    }
//
//    $start = -1;
//    $is_started = false;
//    $has_end = false;
//    $ans = '';
//    for($j = 0; $j < strlen($s) - 1; $j++) {
//        if($is_started === false) {
//            if ($s[$j] < $s[$j + 1]) {
//                $ans .= $s[$j];
//            } else {
//                $start = $j;
//                $is_started = true;
//            }
//        }
//
//        if($is_started === true && $j !== $start) {
//            $base_char = $s[$start];
//            if($s[$j] > $base_char) {
//                $has_end = true;
//                break;
//            } else {
//                $ans .= $s[$j];
//            }
//        }
//    }
//
//    if($has_end === true) {
//        $ans .= $s[$start] . substr($s, $j) ;
//    } else {
//        if($is_started === true) {
//            if($s[$j] < $s[$start]) {
//                $ans .= $s[$j] . $s[$start];
//            } else {
//                $ans .= $s[$start] . $s[$j];
//            }
//        } else {
//            $ans = $s;
//        }
//    }
//
//    echo $ans . PHP_EOL;
//}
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
//
//
//
//
//
