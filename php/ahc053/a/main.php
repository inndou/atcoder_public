<?php

/**
 * $n = 500
 * $m = 50
 *
 */
[$n, $m, $l, $u] = fscanf(STDIN, "%d %d %d %d");

// --------------------- $as -----------------------------
// $a は $u 以下
// $u を一度投げる
$as = array_fill(0, $n, 0);
for($i = 0; $i < $m; ++$i) {
    $as[$i + 450] = $l;
}
// 調整用の階段
$gap = pow(10, 12) * 4;
for($i = 0; $i < $m; ++$i) {
    $as[$i + 400] = $gap / 50 * ($i + 1);
}

$rest = pow(10, 14);


for($i = 0; $i < $m * 8; ++$i) { // のこり8個ずつ
    $as[$i] = random_int(0, intval($rest * 0.12 / 8 / 50)); // 乱数に変更
}
rsort($as);

echo implode(' ', $as) . PHP_EOL;

$stdin = trim(fgets(STDIN));
$bs = array_map('intval', explode(' ', $stdin));

// --------------------- $anss -----------------------------
// $bs から下限を引く
$anss = array_fill(0, $n, 0);
for($i = 0; $i < $m; ++$i) {
    $anss[$i] = $i + 1;
    $bs[$i] -= $l;
}

$k = 0;
for($i = 0; $i < $m; ++$i) {
    if($i === 49) {
        $hoge = '';
    }
    $is_first_cnt = 0;
    while(true) {
        $b = $bs[$i];
        $diff_min = $b;
        $diff_min_key = -1;
        for ($j = 0; $j < $n; ++$j) {
            if($anss[$j] !== 0) continue; // すでに使われている
            $a = $as[$j];
            if (
                ($is_first_cnt < 5 && $diff_min > abs($b - $a) && $b - $a >= 0)
                || ($is_first_cnt >= 5  && $diff_min > abs($b - $a))
            ) {
                $diff_min = abs($b - $a);
                $diff_min_key = $j;
            }
        }

        if ($diff_min_key === -1) {
            break;
        }

        $bs[$i] -= $as[$diff_min_key];
        $anss[$diff_min_key] = $i + 1;
        $k++;
        $is_first_cnt++;

        if ($k >= 450) break;
    }
}

echo implode(' ', $anss) . PHP_EOL;



















