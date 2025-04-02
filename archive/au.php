<?php

fscanf(STDIN, "%d %d %d %d", $a, $m, $l, $r);

if($a <= $l) {
	echo intdiv($r - $a, $m) - intdiv($l - $a, $m) . PHP_EOL;
} else if($a > $r) {
	echo intdiv($a - $l, $m) - intdiv($a - $r, $m) . PHP_EOL;
} else {
	echo intdiv($a - $l, $m) + intdiv($r - $a, $m) + 1 . PHP_EOL;
}

