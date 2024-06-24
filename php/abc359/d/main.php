<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}




// kが回分
$num = intdiv($k, 2);
$div = $k % 2;
$round_halves = [];
for($i_bit = 0; $i_bit < 1 << $num; $i_bit++) {
	$round_halves[] = str_pad(decbin($i_bit), $num, '0', STR_PAD_LEFT);
}

$rounds = [];
foreach($round_halves as $round_half) {
	if($div === 0) {
		$rounds[] = $round_half . strrev($round_half);
	} else {
		$rounds[] = $round_half . '0' . strrev($round_half);
		$rounds[] = $round_half . '1' . strrev($round_half);
	}
}

for($i = 0; $i < $n; $i++) {
	$part = substr($s, $i, $k);
	foreach($rounds as $round) {
		if($part === $round) {
			echo 'YES' . PHP_EOL;
			exit;
		}
	}
}
$hoge = '';



