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
//$pop_count = gmp_popcount($c);
$pop_count = substr_count($bit, '1' );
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

$diff = abs($a - $b);
$base = intdiv($pop_count - $diff, 2);
if($a >= $b) {
    $a_pop_number = $base + $diff;
    $b_pop_number = $base;
} else {
    $a_pop_number = $base;
    $b_pop_number = $base + $diff;
}

// $a
$a_repeat_number = $a - $a_pop_number;
[$a_bit, $a_change_one_count] = arrangeBit($bit, 0, $b_pop_number, $a_repeat_number);
if($a_change_one_count > 0) {
    $a_bit = str_repeat('1', abs($a_change_one_count)) . $a_bit;
}

$b_repeat_number = $b - $b_pop_number;
[$b_bit, $b_change_one_count] = arrangeBit($bit, $b_pop_number, $pop_count, $b_repeat_number);
if($b_change_one_count > 0) {
    $b_bit = str_repeat('1', abs($b_change_one_count)) . $b_bit;
}

if ($a_repeat_number > 60 - $pop_count) {
    echo "-1" . PHP_EOL;
    exit;
}

//echo $a_bit . PHP_EOL;
//echo $b_bit . PHP_EOL;
echo base_convert($a_bit, 2, 10) . ' ' . base_convert($b_bit, 2, 10) . PHP_EOL;


function arrangeBit(string $char_bit, int $start_pop_count, $end_pop_count, $change_one_count): array {
    $char_pop_count = 0;
    for($i = strlen($char_bit) - 1; $i >= 0  ; $i--) {
        if($char_bit[$i] === '1') {
            if($char_pop_count >= $start_pop_count && $char_pop_count < $end_pop_count) {
                $char_bit[$i] = '0';
            }
            $char_pop_count++;
        } else {
            if($change_one_count > 0) {
                $char_bit[$i] = '1';
                $change_one_count--;
            }
        }
    }
    return [$char_bit, $change_one_count];
}





// TODO 20250727
// TODO 111 ^ 1111000 は xorが127 (先頭につける場合は、同じ桁数つける)
// TODO 先頭につけた場合、2 ** 60 を超える場合がある(なるべく中の0を1にする)
// TODO それでも2 ** 60 を超える場合、-1を出力する
