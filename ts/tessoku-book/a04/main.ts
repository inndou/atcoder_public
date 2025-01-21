
const mainTessokuA04 = () => {
    let n = Number(require("fs").readFileSync("/dev/stdin", "utf8").trim());

    let ans = "";
    while(n > 0) {
        ans = (n % 2).toString() + ans;
        n = Math.floor(n / 2)
    }

    console.log(ans.padStart(10, "0"));
}

mainTessokuA04();

