<?php



[$n] = fscanf(STDIN, "%d");
$ds = explode(' ', trim(fgets(STDIN)));

$ans = 0;
foreach ($ds as $key => $d) {
	$months = str_split($key + 1);
	for($day = 1; $day <= $d ; $day++) {
		$tmps = [];
		$days = str_split($day);
		$digits = array_values(array_merge($months, $days));
		foreach ($digits as $key => $digit) {
			$tmps[$digit] = true;
		}
		if (count($tmps) === 1) {
			$ans++;
		}
	}
}
echo $ans . PHP_EOL;

