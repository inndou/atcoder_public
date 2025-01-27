

const mainTessokuA07 = () => {
    const stdin = require("fs").readFileSync('/dev/stdin', "utf-8");
    const stdins = stdin.split("\n");
    const d = Number(stdins[0]);
    const n = Number(stdins[1]);

    const dists: number[] = Array(d).fill(0);
    for(let i = 0; i < n; i++) {
        const [l, r] = stdins[i + 2].split(" ").map(Number);
        dists[l - 1]++;
        dists[r]--;
    }

    let ans = 0;
    for(let i = 0; i < d; i++) {
        ans = ans + dists[i];
        console.log(ans);
    }
}

mainTessokuA07()
