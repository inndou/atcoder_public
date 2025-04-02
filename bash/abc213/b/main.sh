#!/usr/bin/env bash

read -r n;
#read -r n m;
read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

cnt=0
for key in $(for k in "${!as[@]}"; do
  # ネストした中のループ
  echo "$k:${as[$k]}"
done | sort -t: -k2nr | cut -d: -f1); do
  if [[ "${cnt}" -eq 1 ]]; then
    echo "$((key + 1))"
  fi
  cnt=$((cnt + 1))
done
