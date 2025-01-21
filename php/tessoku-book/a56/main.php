<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

// 文字を数値に変換(a:1, b:2, ..., z:26)
$s_ords = array_map(function ($c) {
    return ord($c) - ord('a') + 1;
}, str_split($s));

// 100のn乗
$mod = 2147483647;
$hundred_powers = array_fill(0, $n + 1, null);
$hundred_powers[0] = 1;
for ($i = 0; $i < $n; $i++) {
    $hundred_powers[$i + 1] = ($hundred_powers[$i] * 100) % $mod;
}

// H[1], H[2], ..., H[N] を計算する
$hash_fulls = array_fill(0, $n + 1, null);
$hash_fulls[0] = 0;
for ($i = 0; $i < $n; $i++) {
    $hash_fulls[$i + 1] = ($hash_fulls[$i] * 100 + $s_ords[$i]) % $mod;
}

// ハッシュの計算
// s[l-1:r] のハッシュは($hash_fulls[r] - $hash_fulls[l - 1] * $hundred_powers[r - l + 1]) % $mod
function calculateHash(int $l, int $r, array $hash_fulls, array $hundred_powers, int $mod): int
{
    return ($hash_fulls[$r] - $hash_fulls[$l - 1] * $hundred_powers[$r - $l + 1] % $mod + $mod) % $mod;
}

while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $c, $d] = explode(' ', $stdin);

    $ab_hash = calculateHash($a, $b, $hash_fulls, $hundred_powers, $mod);
    $cd_hash = calculateHash($c, $d, $hash_fulls, $hundred_powers, $mod);

    if($ab_hash === $cd_hash) {
        echo "Yes" . PHP_EOL;
    } else {
        echo "No" . PHP_EOL;
    }
}


//list($N, $Q) = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$S = trim(fgets(STDIN));
//
//$queries = [];
//for ($i = 0; $i < $Q; $i++) {
//    $queries[] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//}
//
//// 文字を数値に変換（0-indexed で実装）
//$T = array_map(function ($c) {
//    return ord($c) - ord('a') + 1;
//}, str_split($S));
//
//// 100 の n 乗を前計算
//$MOD = 2147483647;
//$power100 = array_fill(0, $N + 1, null);
//$power100[0] = 1;
//for ($i = 0; $i < $N; $i++) {
//    $power100[$i + 1] = ($power100[$i] * 100) % $MOD;
//}
//
//// H[1], H[2], ..., H[N] を計算する
//$H = array_fill(0, $N + 1, null);
//$H[0] = 0;
//for ($i = 0; $i < $N; $i++) {
//    $H[$i + 1] = ($H[$i] * 100 + $T[$i]) % $MOD;
//}
//
//// ハッシュ値を求める関数
//// S[l-1:r] のハッシュ値は (H[r] - H[l - 1] * power100[r - l + 1]) % MOD で計算
//function hash_value($l, $r, $H, $power100, $MOD)
//{
//    return ($H[$r] - $H[$l - 1] * $power100[$r - $l + 1] % $MOD + $MOD) % $MOD;
//}
//
//// クエリに答える
//foreach ($queries as $query) {
//    list($a, $b, $c, $d) = $query;
//    $hash1 = hash_value($a, $b, $H, $power100, $MOD);
//    $hash2 = hash_value($c, $d, $H, $power100, $MOD);
//
//    if ($hash1 === $hash2) {
//        echo "Yes\n";
//    } else {
//        echo "No\n";
//    }
//}
