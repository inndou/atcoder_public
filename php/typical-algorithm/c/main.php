<?php


[$n] = fscanf(STDIN, "%d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

$memos = array_fill(0, $n, array_fill(0, 1 << $n, PHP_INT_MAX));
for($i = 0; $i < $n; $i++) {
	for($j = 0; $j < $n; $j++) {
		foreach($memos[$i] as $pos_prev => $memo_values) {
			$pos_cur = $pos_prev | (1 << $j);

			if(isset($memos[$i - 1]) === false) {
				$memos[$i][$pos_cur] = $maps[$i][$j];
			} else {
				$memos[$i][$pos_cur] = min($memos[$i][$pos_prev], $memos[$i - 1][$pos_prev] + $maps[$i][$j]);
			}
		}
	}
}

$hoge = '';