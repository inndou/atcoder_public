<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$dists = [];
while ($sdtin = trim(fgets(STDIN))) {
	$xs = explode(' ', $sdtin);
	foreach ($xs as $key => $x) {
		if(isset($dists[$key]) === true) {
			$dists[$key] += (int)$x;
		} else {
			$dists[$key] = $x;
		}
	}
}

for($i = 0; $i < $m; $i++) {
	if($as[$i] > $dists[$i]) {
		echo 'No' . PHP_EOL;
		exit;
	}
}

echo 'Yes' . PHP_EOL;

