<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < count($as) - 1; $i++) {
    $as_tmp = $as;
    [$as_tmp[$i], $as_tmp[$i + 1]] = [$as_tmp[$i + 1], $as_tmp[$i]];

    for($j = 0; $j < count($as_tmp); $j++) {
        if($as_tmp[$j] != $j + 1) {
            continue 2;
        }
    }
    echo 'Yes' . PHP_EOL;
    exit;
}

echo 'No' . PHP_EOL;

//for($i = 0; $i < count($as); $i++) {
//    for($j = 0; $j < count($as); $j++) {
//        if($i != $j + 1 && $i != $j - 1) {
//            continue;
//        }
//        $bs = $as;
//        [$bs[$i], $bs[$j]] = [$bs[$j], $bs[$i]];
//        if($bs == [1, 2, 3, 4, 5]) {
//            echo "Yes" . PHP_EOL;
//            exit;
//        }
//    }
//}
//
//echo "No" . PHP_EOL;
