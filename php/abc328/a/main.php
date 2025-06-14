<?php
//[$b] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
$ss = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    if($ss[$i] <= $x){
        $ans += $ss[$i];
    }
}

echo $ans . PHP_EOL;












//[$n, $x] = fscanf(STDIN, "%d %d");
//$ss = explode(' ', trim(fgets(STDIN)));
//
//$ans = 0;
//foreach($ss as $s) {
//	if($s <= $x) {
//		$ans += (int)$s;
//	}
//}
//
//echo $ans . PHP_EOL;