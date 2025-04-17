#!/usr/bin/env bash

read -r s t;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if [[ "${s}" < "${t}" ]]; then
  echo 'Yes';
  exit;
fi

  echo 'No';

