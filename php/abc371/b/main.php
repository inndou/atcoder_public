<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = explode(' ', $stdin);
}


$maps = [];
foreach($abs as $ab_values) {
	[$a, $b] = $ab_values;
	if($b === 'M') {
		if(isset($maps[$a]) === false) {
			$maps[$a] = 0;
			echo 'Yes' . PHP_EOL;
		} else {
			echo 'No' . PHP_EOL;
		}
		$maps[$a]++;
	} else {
		echo 'No' . PHP_EOL;
	}
}

