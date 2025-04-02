<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = array_map('intval', explode(' ', $stdin));
}

$moneys = array_fill(0,  $x + 1, false);
$moneys[0] = true;


for ($j = 0; $j < count($abs); $j++) {
	$money_curs = $moneys;
	for($i = 0; $i <= $x; $i ++) {
		if($moneys[$i] === false) {
			continue;
		}

		[$a, $b] = $abs[$j];

		for($k = 1; $k <= $b; $k++) {
			$money_cur = $i + $a * $k;
			if(isset($moneys[$money_cur])) {
				$money_curs[$money_cur] = true;
			}
		}
	}
	$moneys = $money_curs;
}
//var_dump($moneys);
if($moneys[$x] === true) {
	echo 'Yes' . PHP_EOL;
}  else {
	echo 'No' . PHP_EOL;
}


