<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = explode(' ', $stdin);
}

$positions = array_fill(0, $n + 1, array_fill(0, $x + 1, false));
$positions[0][0] = true;


for($i = 0; $i < $n; $i++) {
	[$a, $b] = $abs[$i];

	foreach ($positions[$i] as $key => $position) {
		if ($position > 0) {
			$positions[$i + 1][$key + $a] = true;
			$positions[$i + 1][$key + $b] = true;

			if($i === $n - 1) {
				if($positions[$i + 1][$x] === true) {
					echo 'Yes' . PHP_EOL;
					exit;
				}
			}
		}
	}
}

echo 'No'. PHP_EOL;
