<?php


// bisect_left 相当の関数を用意（単純な2分探索で実装）
function bisect_left(array $arr, int $x): int
{
    $left = 0;
    $right = count($arr);
    while ($left < $right) {
        $mid = intdiv($left + $right, 2);
        if ($arr[$mid] < $x) {
            // $x より小さい場合、探索範囲を右寄せ
            $left = $mid + 1;
        } else {
            // $x 以上の場合、右端を mid に
            $right = $mid;
        }
    }
    return $left;
}

// 標準入力から N を読み取り
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$lis_arrays = [];
$length = 0;

for ($i = 0; $i < $n; $i++) {
//    $pos = bisect_left($lis_arrays, $as[$i]);
    $pos = // 二分探索($lis_array, $as[$i])
    $dp[$i] = $pos;

    // 回数ごとの最大長の更新
    if ($dp[$i] >= $length) {
        $lis_arrays[] = $as[$i];
        $length++;
    } else {
        $lis_arrays[$dp[$i]] = $as[$i];
    }
}

echo $length, PHP_EOL;
