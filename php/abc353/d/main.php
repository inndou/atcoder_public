<?php


[$n] = fscanf(STDIN, "%d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$digit_max = 10;
$mod = 998244353;

$digit_cums = array_fill(0, $n + 1, array_fill(0, $digit_max + 1, 0));
for($i = $n - 1; $i >= 0; $i--) {
    $digit = strlen($as[$i]);
    $digit_cums[$i] = $digit_cums[$i + 1];
    $digit_cums[$i][$digit] = $digit_cums[$i + 1][$digit] + 1;
}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    for($j = 0; $j < $digit_max + 1; $j++) {
        if($digit_cums[$i + 1][$j] === 0) continue;
        $ans = ($ans + ($a * $digit_cums[$i + 1][$j] % $mod)  * (pow(10, $j) % $mod)) % $mod;
    }
}

for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $ans = ($ans + $a * $i) % $mod;
}
echo $ans . PHP_EOL;



