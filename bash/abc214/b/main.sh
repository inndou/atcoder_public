#!/usr/bin/env bash

#read -r n;
IFS=' ' read -r s t;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

ans=0
for (( i = 0; i <= s; i++ )); do
  for (( j = 0; j <= s - i; j++ )); do
    for (( k = 0; k <= s - i - j; k++ )); do
      if (( i * j * k <= t )); then
        ((ans += 1))
      fi
    done;
  done;
done;

echo "$ans"
