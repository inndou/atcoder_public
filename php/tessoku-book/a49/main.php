<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$pqrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$pqrs[] = array_map('intval', explode(' ', $stdin));
}

$targets = array_fill(0, 20, 0);

class State {
	public ?bool $score = null;
	public array $targets = [];
	public ?string $lasMove = null;
	public ?int $lastPos = null;
}

$num_states = [];
$beams = [];
$beams[0][0].score = 0; // TODO
$score = 0; //  TODO
for($i = 1; $i < $t; $i++) {
	for($j = 0; $j < $num_states[$i - 1]; $j++) {
		$state_a = new State();
	}
	[$p, $q, $r] = $pqr;


	// +-のフラグ
	if(rand(1, 100) >  50) {
		$need_plus = true;
	} else {
		$need_plus = false;
	}

	if($need_plus) {
		$targets[$p - 1]++;
		$targets[$q - 1]++;
		$targets[$r - 1]++;
		echo 'A' . PHP_EOL;
	} else {
		$targets[$p - 1]--;
		$targets[$q - 1]--;
		$targets[$r - 1]--;
		echo 'B' . PHP_EOL;
	}

	$score += calculateScore($targets);
}

echo $score . PHP_EOL;


function calculateScore(array $targets): int {
	$score = 0;
	foreach ($targets as $target) {
		if($target === 0) {
			$score++;
		}
	}
	return $score;
}



