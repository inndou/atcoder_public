#!/usr/bin/env bash

read -r a b c;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

for ((i=${a}; i<=${b}; i++)); do
  if (($i % $c == 0)); then
    echo $i
    exit 0
  fi
done
echo -1

