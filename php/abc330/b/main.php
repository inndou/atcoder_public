<?php

[$n, $l ,$r] = fscanf(STDIN, "%d %d %d");
$as = explode(' ', trim(fgets(STDIN)));


$ans = [];
foreach ($as as $a) {
    if($a <= $l) {
        $ans[] = $l;
    } else if($a >= $r) {
        $ans[] = $r;
    } else {
        $ans[] = $a;
    }
//    for ($x = $l; $x <= $r; $x++) {
//        $is_match = true;
//        for ($y = $l; $y <= $r; $y++) {
//            if(abs($x - $a) > abs($y - $a)) {
//                $is_match = false;
//                break;
//            }
//        }
//        if($is_match === true) {
//            $ans[] = $x;
//            break;
//        }
//    }
}

echo implode(' ', $ans) . PHP_EOL;

