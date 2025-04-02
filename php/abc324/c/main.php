<?php

[$n, $t_dash] = fscanf(STDIN, "%d %s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$t_dash_len = strlen($t_dash);
$anss = [];
for($j = 0; $j < $n; $j++) {
	$s = trim(fgets(STDIN));
	$s_len = strlen($s);

	$count = 0;
	if($s_len === $t_dash_len - 1) { // 一つ少ない
		$skip_count = 0;
		for($i = 0; $i < $s_len + 1; $i++) {
			if(isset($s[$count]) === true && $s[$count] === $t_dash[$i]) {
				$count++;
			} else {
				$skip_count++;
			}
			if($skip_count >= 2) {
				continue 2;
			}
		}
	} else if($s_len === $t_dash_len) {
		$diff_count = 0;
		for($i = 0; $i < $s_len; $i++) {
			if ($s[$count] === $t_dash[$i]) {
				$count++;
			} else {
				$count++;
				$diff_count++;
			}
			if($diff_count >= 2) {
				continue 2;
			}
		}
	} else if($s_len === $t_dash_len + 1) {
		$skip_count = 0;
		for($i = 0; $i < $s_len; $i++) {
			if (isset($t_dash[$count]) && $s[$i] === $t_dash[$count]) {
				$count++;
			} else {
				$skip_count++;
			}
			if($skip_count >= 2) {
				continue 2;
			}
		}
	} else {
		continue;
	}

	$anss[] = $j + 1;
}

echo count($anss) . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;
