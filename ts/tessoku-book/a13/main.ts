

function mainTessokuA13() {
    const stdin = require('fs').readFileSync('/dev/stdin', 'utf-8');
    const stdins = stdin.trim().split("\n");
    const [n, k] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    let end = 0;
    let ans = 0;
    for(let start = 0; start < n; start++) {
        while (end < n && as[end] - as[start] <= k) {
            end++;
        }

        ans += end - start - 1;

        if(end - start > 0) {
            //

        } else {
            end++;
        }
    }

    console.log(ans)


    // let j = 0;
    // let ans = 0;
    // for(let i = 0; i < n; i++) {
    //     while (n > j && as[j] - as[i] <= k) {
    //         j++;
    //     }
    //
    //     ans += (j - i) - 1
    //
    //     // if(i > j) {
    //     //     j++;
    //     // }
    // }
    //
    // console.log(ans);
}

mainTessokuA13();
