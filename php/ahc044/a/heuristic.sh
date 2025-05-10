#!/usr/bin/env bash

set -euo pipefail

for i in {0..9}; do
  php main.php < tools/in/000${i}.txt > output.txt
  cd tools && cargo run -r --bin vis in/000${i}.txt ../output.txt && cd ..
done