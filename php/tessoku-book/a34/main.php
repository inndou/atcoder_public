<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$count_max = 10 ** 5;
$dps = array_fill(0, $count_max + 1, 0);
for($i = 1; $i <= $count_max + 1; $i++) {
    $grundy_num_set = new \Ds\Set();
    if($i - $a >= 0) {
        $grundy_num_set->add($dps[$i - $a]);
    }
    if($i - $b >= 0) {
        $grundy_num_set->add($dps[$i - $b]);
    }

    if($i >= min($a, $b))
    for($j = 0; $j < 3; $j++) {
        // この問題の場合、grundy数は高々3
        if($grundy_num_set->contains($j) === false) {
            $dps[$i] = $j;
            break;
        }
    }
}







//$count_max = 10 ** 5;
//$dps = array_fill(0, $count_max + 1, 0);
//for($i = 1; $i <= $count_max + 1; $i++) {
//    $grundy_num_set = new \Ds\Set();
//    if($i - $a >= 0) {
//        $grundy_num_set->add($dps[$i - $a]);
//    }
//    if($i - $b >= 0) {
//        $grundy_num_set->add($dps[$i - $b]);
//    }
//
//    if($i >= min($a, $b))
//    for($j = 0; $j < 3; $j++) {
//        // この問題の場合、grundy数は高々3
//        if($grundy_num_set->contains($j) === false) {
//            $dps[$i] = $j;
//            break;
//        }
//    }
//}
//
//$xor_sum = 0;
//foreach ($as as $a) {
//    $xor_sum = $xor_sum ^ $dps[$a];
//}
//
//if($xor_sum > 0) {
//    echo 'First' . PHP_EOL;
//} else {
//    echo 'Second' . PHP_EOL;
//}

