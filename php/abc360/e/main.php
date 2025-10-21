<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 998244353;

//$numerator = (((($n ** 2) % $mod + $n) % $mod  + 2 * $n * $k) % $mod - 4 * $k) % $mod;
$numerator = (((($n ** 2) % $mod + $n) % $mod  - 2 * $n * $k + $mod * 3) % $mod + (($n * $n % $mod) * $k) % $mod) % $mod ;
$denominator = ($n ** 2) % $mod;
echo "{$numerator} / {$denominator}" . PHP_EOL;
$ans = ($numerator * powMod($denominator, $mod - 2, $mod)) % $mod;
echo $ans . PHP_EOL;

function powMod(int $base, int $exponent, int $mod): int {
    $result = 1;
    /*
     * for ($i = 0; $i < $i_max; $i++) {
     *     if (($exponent >> $i) & 1 === 1) {
     * の場合、$i_maxのエラーに夜上限を決める必要があるので、while文で客順で実行
     */
    while ($exponent > 0) {
        if (($exponent & 1) === 1) {
            $result = ($result * $base) % $mod;
        }
        $base = ($base * $base) % $mod;
        $exponent >>= 1;
    }
    return $result;
}




// TODO 2025-10-22 対称性(左端以外の値は常に同じ)。左端以外は2 / (n^2)で固定。左端の値の期待値を求める