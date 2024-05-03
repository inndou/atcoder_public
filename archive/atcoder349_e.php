<?php


$maps = [];
for($i = 0; $i < 3; $i++) {
	$maps[] = explode(' ', trim(fgets(STDIN)));
}

$colors = [];
for($i = 0; $i < 3; $i++) {
	for($j = 0; $j < 3; $j++) {
		$colors[$i][$j] = 'white';
	}
}


$takahashi_score = 0;
$aoki_score = 0;
function hoge ($i, $j, $user) {
	global $maps;
	global $colors;
	global $takahashi_score;
	global $aoki_score;
	if($colors[$i][$j] !== 'white') {
		return;
	}

	for($k = 0; $k < 3; $k++) {
		for ($l = 0; $l < 3; $l++) {
			if ($user === 'Takahashi') {
				$colors[$k][$l] = 'red';
				$takahashi_score += $maps[$k][$l];
				hoge($k, $l, 'Aoki');
			} else {
				$colors[$k][$l] = 'blue';
				$aoki_score += $maps[$k][$l];
				hoge($k, $l, 'Takahashi');
			}
		}
	}
}

for($i = 0; $i < 3; $i++) {
	for($j = 0; $j < 3; $j++) {
		hoge($i, $j, 'Takahashi');
	}
}