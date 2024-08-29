<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dist_cur = 0;
$dists = [];
$bag = [];
for($i = 0; $i < strlen($s); $i++) {
	if($s[$i] == '(') {
		$dist_cur++;
	} else if($s[$i] == ')') {
		$sub_ss = $dists[$dist_cur] ?? [];
		foreach ($sub_ss as $s_key => $s_value) {
			if(isset($bag[$s_key]) && $bag[$s_key] === true) {
				$bag[$s_key] = false;
			}
		}

		$dist_cur--;
	} else {
		$dists[$dist_cur] ??= [];
		$dists[$dist_cur][$s[$i]] = true;
		if(isset($bag[$s[$i]]) && $bag[$s[$i]] === true) {
			echo 'No' . PHP_EOL;
			exit;
		} else {
			$bag[$s[$i]] = true;
		}
	}
}

echo 'Yes' . PHP_EOL;

