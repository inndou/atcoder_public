#!/usr/bin/env bash

#read -r n;
#read -r -a as
#read -r -a ss
declare -A as;
while read -r line; do
  if [[ -v as[$line] ]]; then
    as[$line]=$((as[$line] + 1));
  else
    as[$line]=1;
  fi
done;

for i in "${as[@]}"; do
  if ((i != 1)); then
    echo "No";
    exit 0;
  fi
done;
echo "Yes";
