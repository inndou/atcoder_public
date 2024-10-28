<?php
namespace ABC363\C;
use Generator;

[$N, $K] = iint(2);
[$S] = istr();
$S = str_split($S);
sort($S);
$ok = 0;
for($i=0;$i<$N-1;$i++){
	if($S[$i] === $S[$i+1]){
		$ok=1;
	}
}
if($ok === 0){
	echo (int)gmp_fact($N);
	exit;
}
$ANS = 0;
$D = [];
$P = $K >> 1;
foreach(next_permutation_all($S) as $V){
	$ANS++;
	for($i=0;$i<=$N-$K;$i++){
		for($j=0;$j<$P;$j++){
			if($V[$i+$j] !== $V[$i+$K-$j-1]){
				continue 2;
			}
		}
		$ANS--;
		continue 2;
	}


}
echo $ANS;

/**
 * next_permutation_all
 *
 * n要素の配列を取り得るn!通りの並び順に並び変える
 *
 * @param array $sorted_array
 * @return Generator
 */
function next_permutation_all(array $sorted_array):Generator
{
	$l = 0;
	yield $sorted_array;
	while(true){
		$r = count($sorted_array) - 1;
		$ti = -1;
		for($i=$r;$i>$l;$i--){
			if($sorted_array[$i - 1] < $sorted_array[$i]){
				$ti = $i - 1;
				break;
			}
		}
		if($ti === -1){
			break;
		}
		$tiv = $sorted_array[$ti];
		for($i=$r;$i>$ti;$i--){
			if($sorted_array[$i] > $tiv){
				$j = $i;
				break;
			}
		}
		[$sorted_array[$ti], $sorted_array[$j]] = [$sorted_array[$j], $sorted_array[$ti]];
		for($i=$ti+1;$i<=$r;$i++,$r--){
			[$sorted_array[$i], $sorted_array[$r]] = [$sorted_array[$r], $sorted_array[$i]];
		}
		yield $sorted_array;
	}
}

/**
 * 多次元配列を初期化する (floatは許容しない)
 *
 * @param mixed $default: デフォルト値
 * @param ...$dimension:  int $r: [0, $r)の配列
 *               [int $l,int $r]: [$l, $l + $r)の配列
 *               [str $l,str $r]: [$l, $r)の配列
 * @return array
 */
function iarr($default, ...$dimension): array
{
	$array = [];
	if(!count($dimension)) return $array;
	$dt = array_shift($dimension);
	if(is_array($dt)){ [$l, $r] = $dt; if(is_int($l) && is_int($r)){$r += $l;}}else{$l = 0; $r = $dt;}
	for($i=$l;$i!==$r;$i++){
		if(count($dimension) === 0) $array[$i] = $default; elseif($i === $l)
			$array[$i] = $t = iarr($default, ...$dimension); else $array[$i] = $t;
	}
	return $array;
}
function iint($N = 1)
{
	return fscanf(STDIN, str_repeat("%d", $N));
}

function istr($N = 1)
{
	return fscanf(STDIN, str_repeat("%s", $N));
}

function ifloat($N = 1)
{
	return fscanf(STDIN, str_repeat("%f", $N));
}
