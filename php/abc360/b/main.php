<?php

//[$n] = fscanf(STDIN, "%d");
[$s, $t] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 1; $i < strlen($s); $i++) {
    $ss = str_split($s, $i);
//    var_dump($ss);
    for ($j = 0; $j < $i; $j++) {
        $string = '';
        foreach ($ss as $s_values) {
            if(isset($s_values[$j]) === false) break;
            $string .= $s_values[$j];
        }

        if ($string === $t) {
            echo 'Yes' . PHP_EOL;
            exit;
        }
    }
}
echo 'No' . PHP_EOL;
