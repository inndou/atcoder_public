<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $c] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$bit = base_convert($c, 10, 2);
//echo $bit . PHP_EOL;
$pop_count = gmp_popcount($c);
$zero_count = strlen($bit) - $pop_count;

if($a + $b < $pop_count) { // 1が足りない
    echo '-1' . PHP_EOL;
    exit;
}
if(abs($a - $b) > $pop_count) {
    echo '-1' . PHP_EOL;
    exit;
}

if($pop_count % 2 === 0) {
    if(($b - $a) % 2 === 0) {
    } else {
        echo '-1' . PHP_EOL;
        exit;
    }
} else {
    if(($b - $a) % 2 === 0) {
        echo '-1' . PHP_EOL;
        exit;
    } else {
    }
}

// $a
$min = min($a, $b);
$a_pop_number = ($pop_count - max($a - $b, 0));
$b_pop_number = ($pop_count - $min) + max($b - $a, 0);

$a_repeat_number = $a - $a_pop_number;
$a_bit = str_repeat('1', $a_repeat_number) . $bit;
$a_bit = arrangeBit($a_bit, $a_pop_number, strlen($bit));

$b_repeat_number = $b - $b_pop_number;
$b_bit = str_repeat('1', $b_repeat_number) . $bit;
$b_bit = arrangeBit($b_bit, $b_pop_number, strlen($bit));

//echo $a_bit . PHP_EOL;
//echo $b_bit . PHP_EOL;
echo base_convert($a_bit, 2, 10) . ' ' . base_convert($b_bit, 2, 10) . PHP_EOL;


function arrangeBit(string $char_bit, int $char_pop_count_max, $bit_len): string {
    $char_pop_count = 0;
    for($i = strlen($char_bit) - 1; $i >=  strlen($char_bit) - $bit_len; $i--) {
        if($char_bit[$i] === '1') {
            if($char_pop_count >= $char_pop_count_max) {
                $char_bit[$i] = '0';
            }
            $char_pop_count++;
        }
    }
    return $char_bit;
}


// TODO 20250727 111 ^ 1111000 は xorが127
