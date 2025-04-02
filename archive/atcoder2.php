<?php

// TODO 一度は解決する
//algorhitm:レベル0バーガーをB・レベルNバーガーを[BレベルN-1バーガーPレベルN-1バーガーB]とする
//レベルNバーガーの下からX層目までのPの数を求めよ[trian]
//cf.


$n = 2;
$x = 7;
$n = 50;
$x = 4321098765432109;
//fscanf(STDIN, "%d %d", $n, $x);

function array_flatten($array) {
	$result = [];
	array_walk_recursive($array, function($item) use (&$result) {
		$result[] = $item;
	});
	return $result;
}

$dp = [];
function makeBurger($n) {
	// 再帰完了条件
	if($n === 0) {
		return ['P'];
	}

//	cf. []を付けているものと付けていないものに注意
	$return_burgers[] = 'B';
	$return_burgers = array_merge($return_burgers, $burgers);
	$return_burgers[] = 'P';
	$return_burgers = array_merge($return_burgers, $burgers);
	$return_burgers[] = 'B';
	return $return_burgers;
}
//cf. 2^50の厚みのバーガーができる

// ハンバーは左右対称
//$burgers = makeBurger($n);
//$count = 0;
//for($i = $x - 1; $i >= 0; $i--) {
//	if($burgers[$i] === 'P') {
//		$count++;
//	}
//}

//echo $count . PHP_EOL;