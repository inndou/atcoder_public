<?php

//[$n] = fscanf(STDIN, "%d");
[$t, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $cs = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $total_c = array_sum($cs);
    // 階乗
    $numerator = factorial($total_c, $m);
    for($j = 0; $j < $n; $j++) {
        $c = $cs[$j];
        $denominator = factorial($c, $m);
//        if(isPrime($m) === true) {
//            $numerator = $numerator * power($denominator, $m - 2, $m) % $m;
//        } else {
            $numerator = $numerator * modinv($denominator, $m) % $m;
//        }
    }
    echo $numerator . PHP_EOL;
}

function modinv($a, $m) {
    // gcd(a, m) = 1 でないと逆元は存在しない
    if (gmp_gcd($a, $m) != 1) return null;

     // φ(m)
    $phi = calculatePhi($m);
    return gmp_intval(gmp_powm($a, $phi - 1, $m));
}

function calculatePhi(int $n): int     {
    $result = $n;

    // 素数を求めるてそれごとに処理する
    for ($divisor = 2; $divisor * $divisor <= $n; $divisor++) {
        if ($n % $divisor == 0) {
            while ($n % $divisor == 0) {
                $n /= $divisor;
            }
            $result -= intdiv($result, $divisor);
        }
    }

    if ($n > 1) {  // その数自体のみのとき
        $result -= intdiv($result, $n);
    }
    return $result;
}

function combination ($n, $r, $mod): int {
    $numerator = factorial($n, $mod);
    $denominator = factorial($r, $mod) * factorial($n - $r, $mod);
    return $numerator * power($denominator, $mod - 2, $mod) % $mod;
}

function factorial(int $n, int $mod): int {
    $ans = 1;
    for($i = 1; $i <= $n; $i++) {
        $ans = ($ans * $i) % $mod;
    }
    return $ans;
}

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

function isPrime(int $x): bool {
    // 4からループ内にはいる
    for($i = 2; $i * $i <= $x; $i++) {
    // 2 以上sqrt($x)以下の判断で十分である
        if($x % $i === 0) {
            return false;
        }
    }
    return true;
}
