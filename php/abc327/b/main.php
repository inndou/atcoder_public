<?php


[$b] = fscanf(STDIN, "%d");
//[$x, $y] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i ** $i <= $b; $i++) {
    if($i ** $i === $b) {
        echo $i . PHP_EOL;
        exit;
    }
}
echo -1 . PHP_EOL;














//[$b] = fscanf(STDIN, "%d");
//
//
//$ok = -1;
//$ng = PHP_INT_MAX;
//while ($ng - $ok > 1) {
//	$mid = intdiv((int)($ok + $ng), 2);
//	if(pow($mid, $mid) <= $b) {
//		$ok = $mid;
//	} else {
//		$ng = $mid;
//	}
//}
//
//if(pow($ok, $ok) === $b) {
//	echo $ok . PHP_EOL;
//} else {
//	echo '-1' . PHP_EOL;
//}


