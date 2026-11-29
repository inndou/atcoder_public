<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_fill(0, $n, 0);
$a_minuses = array_fill(0, $n, 0);
$value_pre = 0;
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));
    $value_cur = $value_pre;

    if($queries[0] === '1') {
        $x = $queries[1] - 1;
        $a_pre = $as[$x];
        $a_pre_bit = decbin($a_pre);
        $as[$x]++;
        $a_cur = $as[$x];
        $a_cur_bit = decbin($a_cur);
        $value_cur_bit = decbin($value_cur);
        $bit_len = max(strlen($a_cur_bit), strlen($value_cur_bit));
        $value_cur_bit = str_pad($value_cur_bit, $bit_len, '0', STR_PAD_LEFT);
        $a_pre_bit = str_pad($a_pre_bit, $bit_len, '0', STR_PAD_LEFT);
        $a_cur_bit = str_pad($a_cur_bit, $bit_len, '0', STR_PAD_LEFT);
        for($j = 0; $j < $bit_len; $j++) {
            if(
                ($a_cur_bit[$j] === '1' && $a_pre_bit[$j] === '0')
                || ($a_cur_bit[$j] === '0' && $a_pre_bit[$j] === '1')
            ) {
                if(isset($value_cur_bit[$j]) && $value_cur_bit[$j] === '1') {
                    $value_cur_bit[$j] = '0';
                } else {
                    $value_cur_bit[$j] = '1';
                }
            }
        }
        $value_cur = bindec($value_cur_bit);
    } else {
        $value_cur >>= 1;
        for($j = 0; $j < $n; $j++) {
            $as[$j]--;
        }
    }

    echo $value_cur . PHP_EOL;
    $value_pre = $value_cur;
}

