<?php


[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
$ts = str_split(trim(fgets(STDIN)));

$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$ans = 0;
for($i = 0; $i < $h; $i++) {
	for ($j = 0; $j < $w; $j++) {
		$y = $i;
		$x = $j;

		// スタート
		if($maps[$y][$x] === '#') {
			break;
		}

		// 移動先
		$is_success = true;
		foreach ($ts as $t) {
			if($t === 'U') {
				$y--;
			} else if($t === 'D') {
				$y++;
			} else if($t === 'L') {
				$x--;
			} else if($t === 'R') {
				$x++;
			}

			// 画面確認
			if($maps[$y][$x] === '#') {
				$is_success = false;
				break;
			}
		}

		if($is_success === true) {
			$ans++;
		}
	}
}

echo $ans . PHP_EOL;



