<?php

[$t] = fscanf(STDIN, "%s");
[$u] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < strlen($t) - strlen($u) + 1; $i++) {
    for($j = 0; $j < strlen($u); $j++) {
        if($u[$j] != $t[$i + $j] && $t[$i + $j] != '?') {
            continue 2;
        }
    }
    echo 'Yes' . PHP_EOL;
    exit;
}
echo 'No' . PHP_EOL;









//for($i = 0; $i < strlen($t); $i++) {
//    $is_same = true;
//    for($j = 0; $j < strlen($u); $j++) {
//        if($i + $j >= strlen($t)) {
//            $is_same = false;
//            break;
//        }
//        if ($t[$i + $j] !== $u[$j] && $t[$i + $j] !== '?') {
//            $is_same = false;
//            break;
//        }
//    }
//
//    if ($is_same === true) {
//        echo 'Yes' . PHP_EOL;
//        exit;
//    }
//}
//echo 'No' . PHP_EOL;
