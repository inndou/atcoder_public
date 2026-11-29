<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$mod = 2147483647;
$base = 10;

$power_max = 10 ** 6 * 2;
$hundred_to_powers = array_fill(0, $power_max, 0);
$hundred_to_powers[0] = 1;
for ($i = 1; $i < $power_max; $i++) {
    $hundred_to_powers[$i] = ($hundred_to_powers[$i - 1] * $base) % $mod;
}

for($i = 0; $i < $t; $i++) {
    [$a] = fscanf(STDIN, "%s");
    [$b] = fscanf(STDIN, "%s");
    $str_len = strlen($a);

    $full_hash_as = calcFullHash($a . $a, $base, $mod); // 2周
    $full_hash_bs = calcFullHash($b . $b, $base, $mod);
//    print_r($hundred_to_powers);
//    print_r($full_hash_as);
//    print_r($full_hash_bs);

    $a_hash = $full_hash_as[$str_len];
    for($j = 0; $j < $str_len; $j++) {
        $b_hash = ($full_hash_bs[$str_len + $j] - $full_hash_bs[$j] * $hundred_to_powers[$str_len] % $mod + $mod) % $mod;
        if($a_hash === $b_hash) {
            echo $j . PHP_EOL;
            continue 2;
        }
//        echo $b_hash . PHP_EOL;
    }
    echo -1 . PHP_EOL;
//    echo $a_hash . PHP_EOL;
}

function calcFullHash(string $str, $base, int $mod): array {
    $str_len = strlen($str);
    $full_hashes = array_fill(0, $str_len + 1, 0);
    for($j = 1; $j < $str_len + 1; $j++) {
        $full_hashes[$j] = ($full_hashes[$j - 1] * $base % $mod + intval($str[$str_len - $j])) % $mod;
    }
    return $full_hashes;
}




// TODO 20260107 巡回するローリングハッシュは長さ2倍で処理(文字列を前後につなぐ)
//   - $base = 10
//   - calcFullHashないで$str . $srtを行っていた場合、ループの回数だけ走りTLEとなっていた
