<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


function makeMap($string): array {
	$maps = [];
	for($i = 0; $i < strlen($string);) {
		$j = $i;
		while($j < strlen($string) && $string[$i] === $string[$j]) {
			$j++;
		}
//		echo $string[$i] . ': ' . ($j - $i) . PHP_EOL;
		$maps[] = [$string[$i], ($j - $i)];
		$i = $j;
	}

	return $maps;
}

$t_maps = makeMap($t);
$s_maps = makeMap($s);

foreach ($t_maps as $key => $t_map_values) {
	[$t_char, $t_num] = $t_map_values;
	if(array_key_exists($key, $s_maps) === true) {
		[$s_char, $s_num] = $s_maps[$key];
	} else {
		echo 'No' . PHP_EOL;
		exit();
	}


	if($t_char !== $s_char) {
		echo 'No' . PHP_EOL;
		exit();
	}
	if($t_num === $s_num) {
		continue;
	} else {
		if($t_num === 1 && $s_num !== 1) {
			echo 'No' . PHP_EOL;
			exit();
		}
		if($s_num === 1) {
			echo 'No' . PHP_EOL;
			exit();
		}
		if($t_num < $s_num) {
			echo 'No' . PHP_EOL;
			exit();
		}
	}
}

echo 'Yes' . PHP_EOL;



