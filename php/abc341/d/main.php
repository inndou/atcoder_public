<?php


[$n, $m, $k] = fscanf(STDIN, "%d %d %d");

$gcd = gcd($n, $m);

//for($i = 0; $i <= 10; $i++) {
//    echo $i . ':' . calcCnt($n, $m, $i ,$gcd) . PHP_EOL;
//}
//
function gcd($x, $y): int {
    if($y === 0) {
        return $x;
    }
    return gcd($y, $x % $y);
}

$ok = -1;
$ng = 10 ** 18;
while ($ng - $ok > 1) {
    $mid = intdiv($ok + $ng, 2);
    if (calcCnt($n, $m, $mid, $gcd) < $k) {
        $ok = $mid;
    } else {
        $ng = $mid;
    }
}

echo $ok + 1 . PHP_EOL;


function calcCnt($n, $m, $x, $gcd):int {
    $num1 = intdiv($x, $n);
    $num2 = intdiv($x, $m);
    $num3 = intdiv($x, $n * $m / $gcd) * 2 ;
    return ($num1 + $num2 - $num3);
}



//// 二分探索
//$ng = -1;
//$ok = pow(10, 18);
//
//while ($ok - $ng > 1) {
//	$mid = intdiv($ng + $ok, 2);
//	if (pass($mid)) {
//		$ok = $mid;
//	} else {
//		$ng = $mid;
//	}
//}
//
//function pass($mid) { // midは値, $kは回数
//	global $point_tmp, $n, $to;
//	$n_sum = intdiv($mid, $point_tmp);
//	$m_sum = intdiv($mid, $n);
//	$n_m_sum = intdiv($mid, gmp_intval(gmp_lcm($point_tmp, $n)));
//
//	if($n_sum + $m_sum - 2 * $n_m_sum >= $to) {
//		return true;
//	} else {
//		return false;
//	}
//}
//
//echo $ok . PHP_EOL;
//
//
//
//// TODO 幅がある場合、の一番左
//
//
////// 最小公倍数
////$lcm = gmp_intval(gmp_lcm($n, $m));
////
////// 最大公約数
////$gcd = gmp_intval(gmp_gcd($n, $m));
////
////$count_in_packet = $k % $lcm; // TODO この部分の数値
////
////// 最大公約数で割ったあまりの部分についてのみ考える
////$count_max = 0;
////$count_values = [];
////$count = 1;
////for($i = 1; $i <= $lcm; $i++) {
////	$n_flag = false;
////	$m_flag = false;
////	if($i % $n == 0) {
////		$n_flag = true;
////	}
////	if ($i % $m == 0) {
////		$m_flag = true;
////	}
////	if(
////		($n_flag && !$m_flag)
////		|| (!$n_flag && $m_flag)
////	) {
////		$count_max++;
////		$count_values[$count] = $i;
////		$count++;
////	}
////}
////
////if($count_max === 0){
////	$ans  = 0;
////} else if($count_max === 1) {
////	$ans = (intdiv($k, $count_max) - 1) * $lcm;
////	$ans += $count_values[1];
////} else {
////	$ans = intdiv($k, $count_max) * $lcm;
////	$ans += $count_values[($k % $count_max)];
////}
////
////echo $ans . PHP_EOL;


// TODO 20260102 lcdの利用