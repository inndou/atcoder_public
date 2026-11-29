<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_len = strlen($s);
$j = 0;
$ans = 0;
for($i = 0; $i < $s_len - 1; $i++) {
    $s_cur = $s[$i];
    while(
        $i + $j + 1 < $s_len
        && $s[$i - $j] === $s_cur
        && intval($s[$i - $j] + 1) === intval($s[$i + $j + 1])
    ) {
        $j++;
        $ans++;
    }
    $j = 0;
}
echo $ans . PHP_EOL;





//$half_length = 0;
//$n = strlen($s);
//$ss = str_split($s);
//$ans = 0;
//for($middle = 0; $middle < $n; $middle++) {
//    $char_pre = '';
//    while(
//        isset($ss[$middle - $half_length])
//        && isset($ss[$middle + $half_length + 1])
//        && $ss[$middle - $half_length] === strval($ss[$middle + $half_length + 1] - 1)
//        && ($char_pre === '' || $char_pre === $ss[$middle - $half_length])
//    ) {
//        $char_pre = $ss[$middle - $half_length];
//        $half_length++;
//    }
//
//    $ans += $half_length;
//    $half_length = 0;
//}
//
//echo $ans . PHP_EOL;

// TODO 20251215 尺取り・111222の中心の2つのアイデアがあり
//   - 1232 のパターンが見落としがち

