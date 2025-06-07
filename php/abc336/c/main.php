<?php

[$n] = fscanf(STDIN, "%d");

if($n === 1) {
    echo 0 . PHP_EOL;
    exit();
}

$n--;
$str = '';
while ($n > 0) {
    $str = ($n % 5) . $str;
    $n = intdiv($n, 5);
}

echo ($str) * 2 . PHP_EOL;


















//if($n === 1) {
//	echo 0 . PHP_EOL;
//	exit;
//}
//
//$n--;
//
//$str = '';
//while ($n > 0) {
//	$str = $n % 5 . $str;
//	$n = intdiv($n, 5);
//}
//
//echo 2 * $str . PHP_EOL;
//
//
////$count = 0;
////for($i = 0; $i < pow(10, 12); $i++) {
////	$digits = str_split($i);
////	$is_good = true;
////	foreach ($digits as $digit) {
////		if($digit % 2 !== 0) {
////			$is_good = false;
////			break;
////		}
////	}
////	if($is_good === true) {
////		$count++;
////		if($count === $n) {
////			echo $i . PHP_EOL;
////			exit;
////		}
////	}
////}
//
