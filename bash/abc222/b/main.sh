#!/usr/bin/env bash

#read -r n;
read -r n p;
read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

ans=0
for (( i = 0; i < n; i++)); do
  if (( "${as[i]}" < "${p}" )); then
    ans=$((ans + 1));
  fi
done;

echo "${ans}"
