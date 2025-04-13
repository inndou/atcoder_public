<?php

[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$o_count = 0;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '?') {
        if($i === 0) {
            if ($s[$i + 1] == 'o') {
                $s[$i] = '.';
            }
        } elseif ($i === $n - 1) {
            if ($s[$i - 1] === 'o') {
                $s[$i] = '.';
            }
        } else {
            if ($s[$i - 1] === 'o' || $s[$i + 1] == 'o') {
                $s[$i] = '.';
            }
        }
    }
    if($s[$i] === 'o') {
        $o_count++;
    }
}

$question_count = 0;
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '?') {
        $question_count++;
    }
}

if($question_count + $o_count === $k) {
    $s = str_replace('?', 'o', $s);
}

$edge_question_count = 0;
$hoge = 0;
$continue = 0;
$chr_pre = '';
for($i = 0; $i < $n; $i++) {
    if($chr_pre === '?') {
        if($s[$i] === '?') {
            $edge_question_count++;
        } else {
            $hoge += ceil($edge_question_count / 2);
            $edge_question_count = 1;
        }
    } else {
        $edge_question_count = 1;
    }
    $chr_pre = $s[$i];
}
if($chr_pre === '?') {
    $hoge += ceil($edge_question_count / 2);
}

if($o_count + $hoge == $k) {
    $s = preg_replace('/\.\?./', '.o.', $s);
    $s = preg_replace('/\.\?$/', '.o', $s);
    $s = preg_replace('/\.\?\?/', '.o.', $s);
}



//echo $question_count . PHP_EOL;
//echo $o_count . PHP_EOL;
echo $s . PHP_EOL;