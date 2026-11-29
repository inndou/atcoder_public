<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_uniques = array_values(array_unique($as));
sort($a_uniques);

//print_r($a_uniques);
for($i = 0; $i < $q; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $left_index = bisect_left($a_uniques, $x);
    if($left_index === $n) {
        echo $x + $y - 1 . PHP_EOL;
    } else {
        $rest = $y - ($a_uniques[$left_index] - $x);
        $right_index = bisect_left_arrange($a_uniques, $left_index, $rest);
        echo $a_uniques[$left_index] + $rest + $right_index - $left_index - 1 . PHP_EOL;
    }
}


//$a_unique_ranks = array_flip($a_unique);
//$a_cums = array_fill(0, $n, 0);
//for($i = 1; $i < $n; $i++) {
//    $a_cums[$i] = $a_cums[$i - 1] + $a_uniques[$i] - $a_uniques[$i - 1] - 1;
//}
//



function bisect_left(array $as, int $target): int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}

function bisect_left_arrange(array $as, $start_index, int $target): int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] - $as[$start_index] - ($mid - $start_index) < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}
// TODO 左端をlowerBound()(c++) or 二分探索
//   右端を二分探索(累積和の場合複雑。index毎に間の数値と間のindexの数値を利用する

