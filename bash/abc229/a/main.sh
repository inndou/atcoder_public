#!/usr/bin/env bash

read -r s1;
read -r s2;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if [[ "${s1:0:1}" == "#" && "${s2:1:2}" == "#" && "${s1:1:2}" == "." && "${s2:0:1}" == "."  ]]; then
  echo 'No';
  exit;
elif [[ "${s1:1:2}" == "#" && "${s2:0:1}" == "#" && "${s1:0:1}" == "." && "${s2:1:2}" == "."  ]]; then
  echo 'No';
  exit;
fi
echo 'Yes';
