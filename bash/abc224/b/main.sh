#!/usr/bin/env bash

read -r h w;
#read -r n m;
#read -r -a as
declare -A as
for ((i=0; i<h; i++)); do
    read -r -a row
    for ((j=0; j<w; j++)); do
        as["$i,$j"]=${row[j]}
    done
done

for ((i=0; i<h-1; i++)); do
  for ((j=0; j<w-1; j++)); do
    v1=${as[$i,$j]}
    v2=${as[$((i+1)),$((j+1))]}
    v3=${as[$i,$((j+1))]}
    v4=${as[$((i+1)),$j]}
    if (( v1 + v2 > v3 + v4 )); then
      echo 'No'
      exit 0
    fi
  done
done

echo 'Yes'
