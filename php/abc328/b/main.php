<?php
[$n] = fscanf(STDIN, "%d");
//[$x, $y] = fscanf(STDIN, "%d %d");
$ds = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$ans = 0;
for($i = 1; $i <= $n; $i++){
    for($j = 1; $j <= $ds[$i - 1]; $j++){
        $tmp = $i . $j;
        $s_pre = substr($tmp, 0, 1);
        $has_answer = true;
        for($k = 1; $k < strlen($tmp); $k++){
            if($s_pre !== substr($tmp, $k ,1)){
                $has_answer = false;
                break;
            }
        }
        if($has_answer){
            $ans++;
        }
    }
}

echo $ans . PHP_EOL;






//[$n] = fscanf(STDIN, "%d");
//$ds = explode(' ', trim(fgets(STDIN)));
//
//$ans = 0;
//foreach ($ds as $key => $d) {
//	$months = str_split($key + 1);
//	for($day = 1; $day <= $d ; $day++) {
//		$tmps = [];
//		$days = str_split($day);
//		$digits = array_values(array_merge($months, $days));
//		foreach ($digits as $key => $digit) {
//			$tmps[$digit] = true;
//		}
//		if (count($tmps) === 1) {
//			$ans++;
//		}
//	}
//}
//echo $ans . PHP_EOL;
//
