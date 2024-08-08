<?php

[$t] = fscanf(STDIN, "%d");

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
	[$n] = fscanf(STDIN, "%d");
	$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
	$anss = [];

	foreach($ps as $key => $p) {
		if($key - ($p - 1) < 0) { // 順番が下がったら当然なし
			continue;
		}

		foreach ($anss as $key2 => $ans) {
			if($ans > $p) {
				unset($anss[$key2]);
			}
		}

		$anss[] = $p;

	}
	echo count($anss) . PHP_EOL;
}