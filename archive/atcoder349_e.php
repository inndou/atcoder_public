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
	global $uvc;
	global $target_colors;
	global $takahashi_score;
	global $aoki_score;
	if($target_colors[$i][$j] !== 'white') {
		return;
	}

	for($k = 0; $k < 3; $k++) {
		for ($l = 0; $l < 3; $l++) {
			if ($user === 'Takahashi') {
				$target_colors[$k][$l] = 'red';
				$takahashi_score += $uvc[$k][$l];
				recurse($k, $l, 'Aoki');
			} else {
				$target_colors[$k][$l] = 'blue';
				$aoki_score += $uvc[$k][$l];
				recurse($k, $l, 'Takahashi');
			}
		}
	}
}

for($i = 0; $i < 3; $i++) {
	for($j = 0; $j < 3; $j++) {
		recurse($i, $j, 'Takahashi');
	}
}