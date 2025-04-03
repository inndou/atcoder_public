<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 2147483647;
$base = 100;
$n = strlen($s);

$s_ord_forwards = array_map('ord', str_split($s));
$s_rev = strrev($s);
$s_ord_backwords = array_map('ord', str_split($s_rev));

// $base(100)のn乗
$hundred_to_n_powers[0] = 1;
for ($i = 1; $i <= $n; $i++) {
    $hundred_to_n_powers[$i] = ($hundred_to_n_powers[$i - 1] * $base) % $mod;
//    cf. $hundred_to_n_powers[$i] = $base ** $i % $mod; の場合、オーバーフロー
}

// $lを固定したハッシュ(順)
$hash_full_forwards = array_fill(0, $n + 1, null);
$hash_full_forwards[0] = 0;
for ($i = 1; $i <= $n; $i++) {
    $hash_full_forwards[$i] = ($hash_full_forwards[$i - 1] * $base + $s_ord_forwards[$i - 1]) % $mod;
}

// $rを固定したハッシュ(逆)
$hash_full_backwards = array_fill(0, $n + 1, null);
$hash_full_backwards[$n] = 0;
for ($i = 1; $i <= $n; $i++) {
    $hash_full_backwards[$i] = ($hash_full_backwards[$i - 1] * $base + $s_ord_backwords[$i - 1]) % $mod;
}

// ハッシュの計算
// s[l-1:r] のハッシュは($hash_fulls[r] - $hash_fulls[l - 1] * $hundred_to_n_powers[r - l + 1]) % $mod
$i_max = PHP_INT_MIN;
for($i = 1; $i <= $n; $i++) {
    $l = $n - $i + 1;
    $r = $n;

    $hash_forward = ($hash_full_forwards[$r] - $hash_full_forwards[$l - 1] * $hundred_to_n_powers[$r - $l + 1] % $mod + $mod) % $mod;

    $l = 1;
    $r = $i;
    $hash_backward = ($hash_full_backwards[$r] - $hash_full_backwards[$l - 1] * $hundred_to_n_powers[$r - $l + 1] % $mod + $mod) % $mod;

    if($hash_forward === $hash_backward) {
        $i_max = max($i_max, $i);
    }
}

echo $s . substr($s_rev, $i_max, $n) . PHP_EOL;


















