<?php
/**
 * Created by IntelliJ IDEA.
 * User: Takashi
 * Date: 2024/05/2024/05/02
 * Time: 15:34
 */

//https://atcoder.jp/contests/abc332/tasks/abc332_d

[$h, $w] = fscanf(STDIN, "%d %d");
$map_as = [];
$map_a_dists = [];
for($i = 0; $i < $h; $i++){
	$maps = explode(' ', trim(fgets(STDIN)));
	$map_as[] = $maps;
	sort($maps);
	if(isset($map_a_dists[implode(':', $maps)]) === true) {
		$map_a_dists[implode(':', $maps)]++;
	} else {
		$map_a_dists[implode(':', $maps)] = 1;
	}
}
$map_bs = [];
$map_b_dists = [];
for($j = 0; $j < $h; $j++){
	$maps = explode(' ', trim(fgets(STDIN)));
	$map_bs[] = $maps;
	sort($maps);
	if(isset($map_b_dists[implode(':', $maps)]) === true) {
		$map_b_dists[implode(':', $maps)]++;
	} else {
		$map_b_dists[implode(':', $maps)] = 1;
	}
}


$hoge = '';