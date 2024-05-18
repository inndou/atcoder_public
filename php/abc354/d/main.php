<?php


[$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");

// 圧縮する部分の面積
$additional_ans = intdiv($c - $a, 4) * intdiv($d - $b, 2) * 4;

// 範囲の圧縮
if($c - $a >= 4 && $d - $b >= 2) {
	$c = $a + ($c - $a) % 4;
	$d = $b + ($d - $b) % 2;
}

$ans = 0;
for($i = $a; $i < $c; $i++) {
	for($j = $b; $j < $d; $j++) {
		$x = $i % 4;
		$y = $j % 2;
		switch ($x) {
			case 0:
				switch ($y) {
					case 0:
						$ans += 1;
						break;
					case 1:
					case -1:
						$ans += 0.5;
						break;
				}
				break;
			case 1:
			case -3:
				switch ($y) {
					case 0:
						$ans += 0.5;
						break;
					case 1:
					case -1:
						$ans += 1;
						break;
				}
				break;
			case 2:
			case -2:
				switch ($y) {
					case 0:
						$ans += 0;
						break;
					case 1:
					case -1:
						$ans += 0.5;
						break;
				}
				break;
			case 3:
			case -1:
				switch ($y) {
					case 0:
						$ans += 0.5;
						break;
					case 1:
					case -1:
						$ans += 0;
						break;
				}
				break;
		}
	}
}

echo ($ans + $additional_ans) * 2 . PHP_EOL;

