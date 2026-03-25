<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MIN;
for($start = 0; $start < strlen($s); $start++) {
    for($end = $start; $end < strlen($s); $end++) {
        $sub_string = substr($s, $start, $end - $start + 1);
        if($sub_string === strrev($sub_string)) {
            $ans = max($ans, strlen($sub_string));

        }
    }
}

echo $ans . PHP_EOL;




// TODO 20250823 ok lengthの考え方に慣れる

//$ans = 0;
//for($length = 1; $length <= strlen($s); $length++) {
//    for($start = 0; $start < strlen($s) - $length + 1; $start++) {
//        $str = substr($s, $start, $length);
//        if($str === strrev($str)) {
//            $ans = max($ans, strlen($str));
//        }
//    }
//}
//
//echo $ans . PHP_EOL;
//


//$ans = PHP_INT_MIN;
//for($len = 1; $len < strlen($s) + 1; $len++) {
//    for($i = 0; $i <= strlen($s) - $len; $i++) {
//        $sub_str = substr($s, $i, $len);
//        if($sub_str == strrev($sub_str)) {
//            $ans = max($ans, strlen($sub_str));
//        }
//    }
//}
//
//echo $ans . PHP_EOL;