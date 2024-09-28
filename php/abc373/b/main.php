<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);
$maps = [];
foreach($ss as $key => $s) {
	$maps[$s] = $key;
}

ksort($maps);

$ans = 0;
$count = 0;
foreach ($maps as $key => $value) {
	if($count === 0) {
		$value_pre = $value;
	}

	$ans += abs($value_pre - $value);
	$value_pre = $value;
	$count++;
}

echo $ans . PHP_EOL;

//$num_pos = [];
//$ss = str_split($s);
//foreach($ss as $key => $s) {
//	switch ($s) {
//		case 'A';
//			$num = 1;
//			break;
//		case 'B';
//			$num = 2;
//			break;
//		case 'C';
//			$num = 3;
//			break;
//		case 'D';
//			$num = 4;
//			break;
//		case 'E';
//			$num = 5;
//			break;
//		case 'F';
//			$num = 6;
//			break;
//		case 'G';
//			$num = 7;
//			break;
//		case 'H';
//			$num = 8;
//			break;
//		case 'I';
//			$num = 9;
//			break;
//		case 'J';
//			$num = 10;
//			break;
//		case 'K';
//			$num = 11;
//			break;
//		case 'L';
//			$num = 12;
//			break;
//		case 'M';
//			$num = 13;
//			break;
//		case 'N';
//			$num = 14;
//			break;
//		case 'O';
//			$num = 15;
//			break;
//		case 'P';
//			$num = 16;
//			break;
//		case 'Q';
//			$num = 17;
//			break;
//		case 'R';
//			$num = 18;
//			break;
//		case 'S';
//			$num = 19;
//			break;
//		case 'T';
//			$num = 20;
//			break;
//		case 'U';
//			$num = 21;
//			break;
//		case 'V';
//			$num = 22;
//			break;
//		case 'W';
//			$num = 23;
//			break;
//		case 'X';
//			$num = 24;
//			break;
//		case 'Y';
//			$num = 25;
//			break;
//		case 'Z';
//			$num = 26;
//			break;
//	}
//	$pos = $key;
//	$num_pos[$num] = $pos;
//}
//
//ksort($num_pos);
//
//$ans = 0;
//foreach($num_pos as $key => $value) {
//	if($key === 1) {
//		$value_pre = $value;
//		continue;
//	}
//
//	$ans += abs($value_pre - $value);
//	$value_pre = $value;
//}
//
//echo $ans . PHP_EOL;





