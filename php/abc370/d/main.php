<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w ,$q] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$yxs = [];
while ($stdin = trim(fgets(STDIN))) {
	$yxs[] = array_map('intval', explode(' ', $stdin));
}

$map_yxs = array_fill(0, $h, array_fill(0, $w, true));
$map_yxs = array_fill(0, $h, array_fill(0, $w, true));

for($xys as $xy_values) {
	[$y, $x] = $xy_values;
	if(isset($map_yxs[$y][$x]) === true) {
		unset($map_yxs[$y][$x]);
	} else {
		$ok = -1;
		$ng = ;
	}
}