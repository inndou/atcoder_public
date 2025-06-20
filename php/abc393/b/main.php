<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($gap = 1; $gap < strlen($s) ; $gap++) {
    for($start = 0; $start < $gap; $start++) {
        $char_pre2 = '';
        $char_pre1 = '';
        for($i = $start; $i < strlen($s); $i += $gap) {
            $char_cur = $s[$i];
            if($char_cur == 'C' && $char_pre1 == 'B' && $char_pre2 == 'A') {
                $ans++;
            }
            $char_pre2 = $char_pre1;
            $char_pre1 = $char_cur;
        }
    }
}

echo $ans . PHP_EOL;















//
//$ans = 0;
//for($gap = 1; $gap < strlen($s); $gap++) {
//    for($start = 0; $start < $gap; $start++) {
//        $str = '';
//        for($i = $start; $i < strlen($s); $i += $gap) {
//            $str .= $s[$i];
//        }
//        $ans += substr_count($str, 'ABC');
//    }
//}
//echo $ans . PHP_EOL;
//
