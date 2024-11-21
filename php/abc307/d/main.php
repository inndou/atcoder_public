<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$lefts = [];
for($i = 0; $i < $n; $i++) {
	// 文字列の長さを変えているので、未定義に来たら終了
	if(isset($s[$i]) === false) {
		break;
	}

	if($s[$i]=== '(') {
//		echo 'left' . PHP_EOL;
		array_push($lefts, $i);
	}
	if($s[$i]=== ')') {
//		echo 'right' . PHP_EOL;
		if(count($lefts) === 0) { // 左括弧がない場合、省略
			continue;
		}
		$left_key = array_pop($lefts);
		$s = substr($s, 0, $left_key) . substr($s, $i + 1);

		// 文字列の長さを変えた分、調整
		$i -= $i - $left_key + 1;
	}
}

echo $s . PHP_EOL;
