
function mainTessokuA05() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);

    let ans = 0;
    for(let i = 1; i <= n; i++){
        for(let j = 1; j <= n; j++){
            if(k - (i + j) >= 1 && k - (i + j) <= n) {
                ans++;
            }
        }
    }
    console.log(ans)

    // let ans = 0;
    // for(let i = 1; i <= n; i++) {
    //     for(let j = 1; j <= n; j++) {
    //         if(i + j < k && k - i - j <= n) {
    //             ans++;
    //         }
    //     }
    // }
    //
    // console.log(ans);
}

mainTessokuA05();

