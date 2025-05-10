<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//while ($stdin = trim(fgets(STDIN))) {

$ss = [];
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	$ss[] = str_split($stdin);
}

$ts = [];
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
    $ts[] = str_split($stdin);
}

function rotate90($array) {
    $n = count($array);
    $m = count($array[0]);
    for($j = 0; $j < $m; $j++) {
        for($i = 0; $i < $n; $i++) {
            $results[$j][$n - 1 - $i] = $array[$i][$j];
            // 標準出力する場合、$array[3 - 1 - $i][$j]
        }
    }
    return $results;
}

//
$rotate90 = function (array $array) {
    $results = [];
    for($i = 0; $i < count($array); $i++) {
        for($j = 0; $j < count($array); $j++) {
            // 右に90度回転は上下客にして転置
            $results[$i][$j] = $array[count($array) - $j - 1][$i];
        }
    }

    return $results;
};



//$results = $rotate($ss);
foreach ($ss as $result) {
    echo implode('', $result) . PHP_EOL;
}
//for($i = 0; $i < $n; $i++) {
//    for($j = 0; $j < $n; $j++) {
//        echo $results[$i][$j];
//    }
//    echo PHP_EOL;
//}

for($i = 0; $i < count($ss); $i++) {
    for($j = 0; $j < count($ss); $j++) {
//        echo $ss[count($ss) - 1 - $j][count($ss) - 1 - $i];
        echo $ss[count($ss) - 1 - $j][$i];
        // 配列に代入する場合、$results[$j][$n - 1 - $i] = $array[$i][$j];
    }
    echo PHP_EOL;
}


//$ss_origins = $ss;
//
//$ans = PHP_INT_MAX;
//for($rotate = 0; $rotate < 4; $rotate++) {
//    $change = 0;
//    for ($i = 0; $i < $n; $i++) {
//        for ($j = 0; $j < $n; $j++) {
//            if ($ss[$i][$j] != $ts[$i][$j]) {
//                $change++;
//            }
//        }
//    }
//    $ss = rotate90($ss);
////    foreach ($ss as $s) {
////        echo implode('', $s) . PHP_EOL;
////    }
//
//    if($rotate === 0) {
//        $ans = min($ans, $change);
//    } elseif ($rotate === 1) {
//        $ans = min($ans, $change + 1);
//    } elseif ($rotate === 2) {
//        $ans = min($ans, $change + 2);
//    } elseif ($rotate === 3) {
//        $ans = min($ans, $change + 3);
//    }
//}
//echo $ans . PHP_EOL;
//
//// 右90回転
//function rotate90($array) {
//    $n = count($array);
//    $m = count($array[0]);
//    for($j = 0; $j < $m; $j++) {
//        for($i = 0; $i < $n; $i++) {
////            echo $array[$m - 1 - $i][$j];
//
//            $results[$j][$n - 1 - $i] = $array[$i][$j];
//        }
////        echo PHP_EOL;
//    }
//    return $results;
//    $hoge = '';
//}
//
