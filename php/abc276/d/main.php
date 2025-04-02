<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$min2 = PHP_INT_MAX;
$min3 = PHP_INT_MAX;
$result_befores = null;
$total_results = [];
foreach($as as $a) {
	$results =  primeFactorization($a);
	$total_results[] = $results;

	if(isset($results[2]) === true) {
		$min2 = min($min2, $results[2]);
		unset($results[2]);
	} else {
		$min2 = 0;
	}
	if(isset($results[3]) === true) {
		$min3 = min($min3, $results[3]);
		unset($results[3]);
	} else {
		$min3 = 0;
	}

	if($result_befores !== null && $results !== $result_befores){
		echo '-1' . PHP_EOL;
		exit;
	}
	$result_befores = $results;
}

$sum_2 = 0;
$sum_3 = 0;
foreach($total_results as $results) {
	if(isset($results[2]) === true) {
		$sum_2 += $results[2] - $min2;
	}
	if(isset($results[3]) === true) {
		$sum_3 += $results[3] - $min3;
	}
}

echo $sum_2 + $sum_3 . PHP_EOL;

function primeFactorization(int $n): array {
	$factors = [];
	// 素数を求める(エラトステネスの篩が必須)
	// sqrt($n) まであるので高速
	$primes = generatePrimes((int)sqrt($n) + 1);

	foreach ($primes as $divisor) {
		while ($n % $divisor == 0) {
			$factors[$divisor] ??= 0;
			$factors[$divisor]++;
			$n /= $divisor;
		}
	}

	if ($n > 1) { // $n は残りの素数
		$factors[$n] = 1;
	}

	return $factors;
}

// エラトステネスの篩
function generatePrimes(int $n): array {
	$isPrimes = array_fill(2, $n - 1, true);
	for ($i = 2; $i * $i <= $n; $i++) {
		if ($isPrimes[$i]) { // 倍数を候補から除外する
			for ($j = $i * $i; $j <= $n; $j += $i) {
				$isPrimes[$j] = false;
			}
		}
	}
	return array_keys(array_filter($isPrimes));
}


//// 使用例
//$number = 72;
//$result = primeFactorization($number);
//echo "素因数分解の結果: " . implode(' x ', $result);
//
//
//$queue = new SplPriorityQueue();
//$min = PHP_INT_MAX;
//foreach($as as $a) {
//	$queue->insert($a, $a);
//	$min = min($min, $a);
//}
//
//$ans = 0;
//$completed = [];
//while ($queue->isEmpty() === false) {
//	$a = $queue->extract();
//
//	if($a === $min) {
//		$completed[] = $a;
//	} else { // 小さくしてストックに入れる
//		while ($a > $min) {
//			if($a % 3 === 0){
//				$a = $a / 3;
//			} else if($a % 2 === 0) {
//				$a = $a / 2;
//			} else {
//				echo '-1' . PHP_EOL;
//				exit;
//			}
//			$ans++;
//		}
//		if($a === $min) {
//			$completed[] = $a;
//		} else {
//			foreach($completed as $completed_value) { // 一度吐き出す
//				$queue->insert($completed_value, $completed_value);
//			}
//			$completed = [];
//			$queue->insert($a, $a);
//		}
//		$min = min($min, $a);
//	}
//}
//
//echo $ans . PHP_EOL;




