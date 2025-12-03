

# for line in {00..02}; do ./test.sh $line; done
# for line in {00..02}; do ./test.sh $line; done 2> /dev/null | awk 'sum+=$3{print $3} END{print sum}'

php main.php < tools/in/00${1}.txt > output.txt
cd tools; cargo run -r --bin vis in/00${1}.txt ../output.txt; cd ..