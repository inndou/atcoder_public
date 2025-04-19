#!/usr/bin/env bash

read -r n;
read -r s;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;


if [[ "${s:$n - 1:1}" == 'o' ]]; then
  echo 'Yes'
  exit;
fi

echo 'No'
