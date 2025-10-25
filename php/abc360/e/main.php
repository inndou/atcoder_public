<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 998244353;

$dps = [];
$dps[0] = 1;
for($i = 1; $i <= $k; $i++) {
//    $p = 1 - 2 * ($n - 1) / $n ** 2; // 2 * ($n - 1) / $n ** 2 は 左から移動する確率。1 - 左から移動する確率 = 左から移動しない確率
//    $q = 2 / $n ** 2; // 左へ移動するる確率
//    $dps[$i] = (1 - $p) * $dps[$i - 1] * $q * (1 - $dps[$i - 1]);
    $p = ( (2 * (($n - 1) % $mod)) % $mod ) * powMod(($n ** 2) % $mod, $mod - 2, $mod) % $mod;
    $q = 2 * powMod(($n ** 2) % $mod, $mod - 2, $mod) % $mod;
    $dps[$i] = (((1 - $p - $q) % $mod + $mod) % $mod ) * $dps[$i - 1] % $mod;
    $dps[$i] = ($dps[$i] + $q) % $mod;
}

$ans = $dps[$k];

// 期待値 exp = ans + ((1 - ans)/($n - 1)) * ($n * ($n + 1)/2 - 1)
$a = ((($n % $mod) * (($n + 1) % $mod)) % $mod * powMod(2, $mod - 2, $mod) % $mod - 1 + $mod ) % $mod; // ($n * ($n + 1)/2 - 1)
$b = powMod($n - 1, $mod - 2, $mod); // (1 / ($n - 1))

$ans = ($ans + ( ((1 - $ans + $mod) % $mod ) * $b % $mod ) * $a ) % $mod;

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




// TODO 2025-10-22 対称性(左端以外の確率は常に同じ)。左端以外は2 / (n^2)で固定。左端の値の確率を求める
//   $p = 1 - 2 * ($n - 1) / $n ** 2; // 2 * ($n - 1) / $n ** 2 は 左から移動する確率。1 - 左から移動する確率 = 左から移動しない確率
//   $q = 2 / $n ** 2; // 左へ移動するる確率
//   $dps[$i] = (1 - $p) * $dps[$i - 1] * $q * (1 - $dps[$i - 1]);
//   期待値 exp = ans + ((1 - ans)/($n - 1)) * ($n * ($n + 1)/2 - 1)
