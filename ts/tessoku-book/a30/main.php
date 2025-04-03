<?php

[$n, $r] = fscanf(STDIN, "%d %d");
$mod = 1000000007;
$numerator = gmp_intval(gmp_mod(gmp_fact($n), $mod));
$denominator = gmp_intval(gmp_mod(gmp_mul(gmp_fact($n - $r), gmp_fact($r)), $mod));
$ans = $numerator * power($denominator, $mod - 2, $mod) % $mod;
echo gmp_strval($ans) . PHP_EOL;

function power(int $x, int $y, int $mod): int {
    $result = 1;
    $i_max = 30; // 数値が上がりすぎないようにある程度の数に収める
    for ($i = 0; $i < $i_max; $i++) {
        // powを使っているが、$i = 30まで
        $two_to_i_power = pow(2, $i);
        if (intdiv($y, $two_to_i_power) % 2 == 1) {
            // if ($y & $two_to_i_power) { の場合、ok
            $result = ($result * $x) % $mod;
        }
        $x = ($x * $x) % $mod;
    }
    return $result;
}
