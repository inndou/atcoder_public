<?php


[$n] = fscanf(STDIN, "%d");

$mod = 998244353;
$base = powMod(10, strlen($n), $mod); // TODO

$ans = 0;
$r_n_1 = powMod($base, $n, $mod);

$ans = ($r_n_1 - 1) * powMod($base - 1, $mod - 2, $mod) % $mod;
//echo $ans . PHP_EOL;
$ans = (($n % $mod) * $ans) % $mod;
echo $ans . PHP_EOL;
//
//echo power(10, 5, $mod) . PHP_EOL;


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



// TODO 20251015 10の部分は等比数列の和の公式。a ** (n + 1)の部分は繰り返し二乗法
// TODO フェルマーの小定理の式の理解