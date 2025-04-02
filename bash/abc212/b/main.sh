#!/usr/bin/env bash

read -r x;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

x1=${x:0:1}
x2=${x:1:1}
x3=${x:2:1}
x4=${x:3:1}


if (( x1 == x2 && $x2 == $x3 && $x3 == $x4 )); then
  echo "Weak"
elif [[ $x == 0123 || $x == 1234 || $x == 2345 || $x == 3456 || $x == 4567 || $x == 5678 || $x == 6789 || $x == 7890 || $x == 8901 || $x == 9012 ]]; then
  echo "Weak"
else
  echo "Strong"
fi
