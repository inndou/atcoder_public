<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dp[0] = [
	'R' => 0,
	'S' => 0,
	'P' => 0
];

for($i = 0; $i < $n; $i++) {
	// 種類分け
	$enemy_char = $s[$i];
	$win_char = '';
	$even_char = '';
	if($s[$i] === 'R') {
		$win_char = 'P';
		$even_char = 'R';
	} else if($s[$i] === 'P') {
		$win_char = 'S';
		$even_char = 'P';
	} elseif($s[$i] === 'S') {
		$win_char = 'R';
		$even_char = 'S';
	}

	foreach (['R', 'S', 'P'] as $my_char) {
		foreach ($dp[$i] as $my_char_before => $value) {
			if($my_char === $my_char_before) {
				$dp[$i + 1][$my_char] = $dp[$i + 1][$my_char] ?? -1;
				continue; // 前回と同じ場合は、抜け出し
			}
			if($value === -1) {
				continue; // 前回が負けの場合は、抜け出し
			}

			if($my_char === $win_char) {
				$dp[$i + 1][$my_char] = max($dp[$i + 1][$my_char] ?? 0, $value + 1);
			} else if($my_char === $even_char) {
				$dp[$i + 1][$my_char] = max($dp[$i + 1][$my_char] ?? 0, $value);
			} else {
				$dp[$i + 1][$my_char] = $dp[$i + 1][$my_char] ?? -1;
			}
		}
	}
}

echo max($dp[$n]) . PHP_EOL;
































