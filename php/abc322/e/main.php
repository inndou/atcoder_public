<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $p] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$j_max = ($p + 1) ** $k;
$dps = array_fill(0, $n + 1, array_fill(0, $j_max, PHP_INT_MAX));
$dps[0][0] = 0;
for($i = 1; $i <= $n; $i++) {
	$cas = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $c = $cas[0];
    $as = array_slice($cas, 1);

    $num = hexTodec(implode('', $as), $p);
//    echo implode('', $as) . PHP_EOL;
//    echo $num . PHP_EOL;

    for($j = 0; $j < $j_max; $j++) {
        if($dps[$i - 1][$j] !== PHP_INT_MAX) {
            $sum_dec = sumDec($j, $num, $p);
            // 追加あり
            $dps[$i][$sum_dec] = min($dps[$i][$sum_dec], $dps[$i - 1][$j] + $c);

            // 追加なし
            $dps[$i][$j] = min($dps[$i][$j], $dps[$i - 1][$j]);
        }
    }
}
if($dps[$n][$j_max - 1] === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
} else {
    echo $dps[$n][$j_max - 1] . PHP_EOL;
}

function sumDec(int $num_0, int $num_1, $p): int {
    $str_0 = decToHex($num_0, $p);
    $str_1 = decToHex($num_1, $p);
    $str_len = max(strlen($str_0), strlen($str_1));
    $str_0 = str_pad($str_0, $str_len, "0", STR_PAD_LEFT);
    $str_1 = str_pad($str_1, $str_len, "0", STR_PAD_LEFT);

    $str = '';
    for($i = 0; $i < $str_len; $i++) {
        $digit = $str_0[$i] + $str_1[$i];
        if($digit > $p) $digit = $p;
        $str .= $digit;
    }

    return hexToDec($str, $p);
}

function hexToDec (string $str, $p): int {
    $num = 0;
    for($i = 0; $i < strlen($str); $i++) {
        $num = $num * ($p + 1) + intval($str[$i]);
    }
    return $num;
}

function decToHex(int $n, int $p): string {
    $str = '';
    while($n > 0) {
        $str = strval($n % ($p + 1)) . $str;
        $n = intdiv($n, $p + 1);
    }
    return $str;
}



//$cs = [];
//$a_10s = array_fill(0, $n, $p);
//for($i = 0; $i < $n; $i++) {
//	$cas[$i] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    $c = $cas[$i][0];
//    $as = array_slice($cas[$i], 1);
//    $a_10s[$i] = change6to10(implode($as));
//    $cs[$i] = $c;
//}
//
//$dps = array_fill(0, $n + 1, array_fill(0, ($p + 1) ** $k, PHP_INT_MAX));
//$dps[0][0] = 0;
//
//for($i = 0; $i < $n; $i++) {
//    for ($j = 0; $j < ($p + 1) ** $k; $j++) {
//        // 配る
//        if($dps[$i][$j] === PHP_INT_MAX) continue;
//
//        // 追加あり
//        $j_cur = calculateAdd($j, $a_10s[$i]);
////        if($j_cur >= 5 ** $k) {
////            $j_cur = 5 ** $k;
////        }
//
//        $dps[$i + 1][$j_cur] = min(
//            $dps[$i + 1][$j_cur],
//            $dps[$i][$j] + $cs[$i]
//        );
//
//        // 追加なし
//        $dps[$i + 1][$j] = min(
//            $dps[$i + 1][$j],
//            $dps[$i][$j]
//        );
//    }
//}
//
//if($dps[$n][($p + 1) ** $k - 1] === PHP_INT_MAX) {
//    echo -1 . PHP_EOL;
//    exit;
//}
//echo $dps[$n][($p + 1) ** $k - 1] . PHP_EOL;
//
//
//function change6to10(string $n): int {
//    global $p;
//    $decimal = 0;
//    for($i = 0; $i < strlen($n); $i++) {
//        $decimal = $decimal * ($p + 1) + intval($n[$i]);
//    }
//    return $decimal;
//}
//
//function calculateAdd(int $x, int $y) {
//    global $num_in_shop_max, $p;
//    $result = '';
//    $x6 = base_convert($x, 10, ($p + 1));
//    $x6 = str_pad($x6, $num_in_shop_max, '0', STR_PAD_LEFT);
//    $y6 = base_convert($y, 10, ($p + 1));
//    $y6 = str_pad($y6, $num_in_shop_max, '0', STR_PAD_LEFT);
//    for($i = 0; $i < $num_in_shop_max; $i++) {
//        $digit = $x6[$i] + $y6[$i];
//        if($digit > $p) {
//            $digit = $p;
//        }
//        $result .= $digit;
//    }
//
//    return base_convert($result, $p + 1, 10);
//}



// TODO 20250825 5進数のビット演算の|もどき $k, $pの上限は5 ($p + 1) ** $k <= 3125
 # TODO 6以上の上限をどうする
            # TODO 複雑になるので0padする
            #   引き算はややこしいので足し算にする
            # TODO 最後の桁数をみた場合、ok
 # TODO ポップコーンの拡張と考えるのが一番シンプルである



