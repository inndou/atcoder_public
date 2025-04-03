<?php


// 以下あっているが、非常に理解が難しい

[$n] = fscanf(STDIN, "%d");
$mod = '998244353';
$ans = '0';

if ($n == 1) {
	echo '1' . PHP_EOL;
	exit;
}

// パワーオブ10を事前に計算
$pow10 = ['1'];
for ($i = 1; $i <= 20; $i++) {
	$pow10[$i] = bcmul($pow10[$i - 1], '10');
}

for ($i = 1; $i <= 20; $i++) {
	if (bccomp($n, bcsub($pow10[$i], '1')) >= 0) {
		$x = bcsub($pow10[$i], $pow10[$i - 1]);
	} else {
		$x = bcadd(bcsub($n, bcsub($pow10[$i - 1], '1')), '0');
		$sum = bcdiv(bcmul($x, bcadd($x, '1')), '2');
		$ans = bcmod(bcadd($ans, bcmod($sum, $mod)), $mod);
		break;
	}
	$sum = bcdiv(bcmul($x, bcadd($x, '1')), '2');
	$ans = bcmod(bcadd($ans, bcmod($sum, $mod)), $mod);
}

echo $ans . PHP_EOL;
