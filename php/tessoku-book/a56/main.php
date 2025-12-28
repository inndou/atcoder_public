<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$max = strlen($s);
$mod = 2147483647;
$base = 100;

$hundred_powers = array_fill(0, $max + 1, -1);
$hundred_powers[0] = 1;
for($i = 1; $i <= $max; $i++) {
    $hundred_powers[$i] = ($hundred_powers[$i - 1] * $base) % $mod;
}

$hash_fulls = array_fill(0, $max + 1, -1);
$hash_fulls[0] = 0;
for($i = 1; $i <= $max; $i++) {
    $hash_fulls[$i] = ($hash_fulls[$i - 1] * $base + ord($s[$i - 1])) % $mod;
}

for($i = 0; $i < $q; $i++) {
    [$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");
    $a--; $b--; $c--; $d--;
    $hash0 = $hash_fulls[$b + 1] - ($hash_fulls[$a] * $hundred_powers[$b - $a + 1]) % $mod;
    $hash1 = $hash_fulls[$d + 1] - ($hash_fulls[$c] * $hundred_powers[$d - $c + 1]) % $mod;
    if($hash0 === $hash1) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}





//// 文字を数値に変換()
//$s_ords = array_map(function ($c) {
//    return ord($c) - ord('a') + 1;
//}, str_split($s));
//
//// 100のn乗
//$mod = 2147483647;
//$hundred_powers = array_fill(0, $n + 1, null);
//$hundred_powers[0] = 1;
//for ($i = 0; $i < $n; $i++) {
//    $hundred_powers[$i + 1] = ($hundred_powers[$i] * 100) % $mod;
//}
//
//// H[1], H[2], ..., H[N] を計算する
//$hash_fulls = array_fill(0, $n + 1, null);
//$hash_fulls[0] = 0;
//for ($i = 0; $i < $n; $i++) {
//    $hash_fulls[$i + 1] = ($hash_fulls[$i] * 100 + $s_ords[$i]) % $mod;
//}
//
//// ハッシュの計算
//// s[l-1:r] のハッシュは($hash_fulls[r] - $hash_fulls[l - 1] * $hundred_powers[r - l + 1]) % $mod
//function calculateHash(int $l, int $r, array $hash_fulls, array $hundred_powers, int $mod): int
//{
//    return ($hash_fulls[$r] - $hash_fulls[$l - 1] * $hundred_powers[$r - $l + 1] % $mod + $mod) % $mod;
//}
//
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b, $c, $d] = explode(' ', $stdin);
//
//    $ab_hash = calculateHash($a, $b, $hash_fulls, $hundred_powers, $mod);
//    $cd_hash = calculateHash($c, $d, $hash_fulls, $hundred_powers, $mod);
//
//    if($ab_hash === $cd_hash) {
//        echo "Yes" . PHP_EOL;
//    } else {
//        echo "No" . PHP_EOL;
//    }
//}


