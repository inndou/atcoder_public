
class BitTessokuA06 {
    #_n: number;
    #_trees: number[];

    public constructor(n: number) {
        this.#_n = n;
        this.#_trees = [...Array(n + 1)].fill(0);
    }

    public add(pos: number, value: number) {
        for(let index = pos + 1; index <= this.#_n; index += index & -index) {
            this.#_trees[index] += value;
        }
    }

    public sum(pos: number) {
        let sum = 0;
        // TODO
        for(let index = pos + 1; index > 0; index -= index & -index) {
            sum += this.#_trees[index];
        }
        return sum;
    }
}












function mainTessokuA06() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.split("\n");
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);

    const bit = new BitTessokuA06(n);
    for(let i =0; i < n; i++) {
        bit.add(i, as[i]);
    }

    for(let i = 0; i < q; i++) {
        const [l, r] = stdins[i + 2].split(" ").map(Number);
        console.log(bit.sum(r - 1) - bit.sum(l - 2));
    }

    // const dists = [];
    // dists[0] = 0;
    // for(let i = 1; i <= n; i++) {
    //     dists[i] = dists[i - 1] + as[i - 1];
    // }
    //
    // for(let i = 0; i < q; i++) {
    //     const [l, r] = stdins[i + 2].split(" ").map(Number);
    //     console.log(dists[r] - dists[l - 1]);
    // }
}

mainTessokuA06();

