#!/usr/bin/env bash

read -r n k a;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

#if (( n - a >= k)); then
#  echo $((($a + $k) % $n))
#else
#  echo $((($a + $k - 1) % $n))
#fi
ans=$((($a + $k - 1) % $n))

if ((ans == 0)); then
  echo $n
else
  echo $ans
fi
