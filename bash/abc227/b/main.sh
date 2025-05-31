#!/usr/bin/env bash

read -r n;
#read -r n m;
read -r -a ss
#as=();
#while read -r line; do
#	as+=("$line");
#done;

ans=0
for s in "${ss[@]}"; do
#  echo ${s}
  for a in {1..1000}; do
    for (( b = 1; b <= 1000 / $a; b++)); do
      if (( 4 * a * b + 3 * a + 3 * b == s)); then
        ans=$((ans + 1))
        break 2
      fi
    done
  done
done

echo $((n - ans))
