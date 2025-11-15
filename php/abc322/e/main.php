<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $p] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$cs = [];
$a_10s = array_fill(0, $n, $p);
for($i = 0; $i < $n; $i++) {
	$cas[$i] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $c = $cas[$i][0];
    $as = array_slice($cas[$i], 1);
    $a_10s[$i] = change6to10(implode($as));
    $cs[$i] = $c;
}

$dps = array_fill(0, $n + 1, array_fill(0, ($p + 1) ** $k, PHP_INT_MAX));
$dps[0][0] = 0;

for($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < ($p + 1) ** $k; $j++) {
        // 配る
        if($dps[$i][$j] === PHP_INT_MAX) continue;

        // 追加あり
        $j_cur = calculateAdd($j, $a_10s[$i]);
//        if($j_cur >= 5 ** $k) {
//            $j_cur = 5 ** $k;
//        }

        $dps[$i + 1][$j_cur] = min(
            $dps[$i + 1][$j_cur],
            $dps[$i][$j] + $cs[$i]
        );

        // 追加なし
        $dps[$i + 1][$j] = min(
            $dps[$i + 1][$j],
            $dps[$i][$j]
        );
    }
}

if($dps[$n][($p + 1) ** $k - 1] === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
    exit;
}
echo $dps[$n][($p + 1) ** $k - 1] . PHP_EOL;


function change6to10(string $n): int {
    global $p;
    $decimal = 0;
    for($i = 0; $i < strlen($n); $i++) {
        $decimal = $decimal * ($p + 1) + intval($n[$i]);
    }
    return $decimal;
}

function calculateAdd(int $x, int $y) {
    global $num_in_shop_max, $p;
    $result = '';
    $x6 = base_convert($x, 10, ($p + 1));
    $x6 = str_pad($x6, $num_in_shop_max, '0', STR_PAD_LEFT);
    $y6 = base_convert($y, 10, ($p + 1));
    $y6 = str_pad($y6, $num_in_shop_max, '0', STR_PAD_LEFT);
    for($i = 0; $i < $num_in_shop_max; $i++) {
        $digit = $x6[$i] + $y6[$i];
        if($digit > $p) {
            $digit = $p;
        }
        $result .= $digit;
    }

    return base_convert($result, $p + 1, 10);
}



// TODO 20250825 5進数のビット演算の|もどき $k, $pの上限は5 ($p + 1) ** $k <= 3125
 # TODO 6以上の上限をどうする
            # TODO 複雑になるので0padする
            #   引き算はややこしいので足し算にする
            # TODO 最後の桁数をみた場合、ok



