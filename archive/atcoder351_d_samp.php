<?php

list($h, $w) = explode(" ", trim(fgets(STDIN)));

$h = (int)$h;
$w = (int)$w;

$map = [];

while ($stdin = trim(fgets(STDIN))) {
	$map[] = str_split($stdin);
}

$way =
	[
		[0, 1],
		[1, 0],
		[0, -1],
		[-1, 0],
	];

$global_visiteds = array_fill(0, $h, array_fill(0, $w, 0));
$ans = 1;
for ($i = 0; $i < $h; $i++) {

	for ($j = 0; $j < $w; $j++) {
		// echo "{$i}/{$j}\n";

		if ($global_visiteds[$i][$j]) {
			continue;
		}
		$global_visiteds[$i][$j] = 1;

		//磁石はキューに入れない
		if ($map[$i][$j] === "#") {
			continue;
		}

		$queue[] = [$i, $j];
		$t_ans = 1;
		$local_visiteds = [];
		$local_visiteds[$i][$j] = 1;
		while ($queue) {

			$temp = $queue;
			$queue = [];
			// var_dump($temp);

			foreach ($temp as $v) {
				$y = $v[0];
				$x = $v[1];
				$t_queue = [];
				//先に磁石がないか確認
				foreach ($way as $way_v) {
					$t_y = $y + $way_v[0];
					$t_x = $x + $way_v[1];

					if ($t_y < 0 || $t_x < 0 || $t_y >= $h || $t_x >= $w) {
						continue;
					}
					if ($map[$t_y][$t_x] === "#") {
						$t_queue = [];
						break;
					}

					if (isset($local_visiteds[$t_y][$t_x])) {
						continue;
					}

					$t_queue[] = [$t_y, $t_x];
				}
				foreach ($t_queue as $vv) {
					$global_visiteds[$vv[0]][$vv[1]] = 1;
					$local_visiteds[$vv[0]][$vv[1]] = 1;
					$queue[] = $vv;
					$t_ans++;
				}

			}
		}

		$ans = max($ans, $t_ans);

	}

}

echo $ans;

// $n = trim(fgets(STDIN));
// list($s,$t) = explode(" ",trim(fgets(STDIN)));
// $s=(int)$s;$t=(int)$t;
// while($stdin = trim(fgets(STDIN))){
// }

