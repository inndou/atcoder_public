



php main.php < tools/in/00${1}.txt > output.txt
cd tools; cargo run -r --bin vis in/00${1}.txt ../output.txt; cd ..