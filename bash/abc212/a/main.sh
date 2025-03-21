#!/usr/bin/bash

set -euo pipefail

read a b;

if [[ 0 -le $a && $b -eq 0 ]]; then
  echo 'Gold';
elif [[ 0 -eq $a && $b -ge 0 ]]; then
  echo 'Silver';
else
  echo 'Alloy';
fi


