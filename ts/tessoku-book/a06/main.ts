
class BinaryIndexedTreeTessokuA06 {
    #_trees: number[];
    #_treeSize: number;

    constructor(n: number) {
        this.#_treeSize = 1;
        while(this.#_treeSize < n) {
            this.#_treeSize *= 2;
        }

        this.#_trees = Array(this.#_treeSize + 1).fill(0);
    }

    public update(leafPos: number, value: number) {
        for(let i = leafPos + 1; i < this.#_treeSize; i += -i & i) {
            this.#_trees[i] += value;
        }
    }

    public query(leafPos: number) {
        let value = 0;
        for(let i = leafPos + 1; i > 0; i -= i & -i ) {
            value += this.#_trees[i];
        }
        return value;
    }




    public getTrees(): number[] {
        return this.#_trees;
    }
}



// class BinaryIndexedTreeTessokuA06 {
//     #_trees: number[];
//     #_treeSize: number;
//
//     constructor(n: number) {
//         this.#_treeSize = 1
//         while (this.#_treeSize < n) {
//             this.#_treeSize *= 2;
//         }
//
//         this.#_trees = Array(this.#_treeSize + 1).fill(0);
//     }
//
//     public update(pos: number, value: number): void {
//         // let cnt = 0;
//         for(let index = pos + 1; index <= this.#_treeSize; index += -index & index) {
//             // console.log(index)
//             // cnt ++;
//             // if(cnt === 5) break;
//             this.#_trees[index] += value;
//         }
//     }
//     // 1 2 3 4 5 6 7 8
//     // 1 1 1 1 1 1 1 1
//     // 1 2 1 4 1 2 1 8
//     // 001 010 011 100 101 110 111 1000
//
//     public query(rightPos: number): number {
//         let result = 0;
//         for(let index = rightPos + 1; index > 0; index -= -index & index) {
//             result += this.#_trees[index];
//         }
//         return result;
//     }
//
//     public getTrees() {
//         return this.#_trees;
//     }
//
//     public lowerBound(value: number) {
//         let i = 1
//         while (i * 2 <= this.#_treeSize) {
//             i *= 2
//         }
//     }
// }














function mainTessokuA06() {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    const stdins = stdin.split("\n");
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);

    const bit = new BinaryIndexedTreeTessokuA06(n);
    for(let i = 0; i < n; i++) {
        // bit.update(i, as[i]);
        bit.update(i, 1);
    }

    for(let i = 0; i < n; i++) {
        console.log(bit.query(i))
    }
    console.log(bit.getTrees())

    // for(let i = 0; i < n; i++) {
    //     console.log(bit.query(i))
    // }

    // for (let i = 0; i < q; i++) {
    //     const [l, r] = stdins[2 + i].trim().split(" ").map(Number);
    //     const ans = bit.query(r - 1) - bit.query(l - 2)
    //     console.log(ans)
    // }


    // const cums = Array(n + 1).fill(0)
    // for(let i = 1; i < n + 1; i++) {
    //     cums[i] = cums[i - 1] + as[i - 1];
    // }
    //
    // for (let i = 0; i < q; i++) {
    //     const [l, r] = stdins[2 + i].trim().split(" ").map(Number);
    //     console.log(cums[r] - cums[l - 1])
    // }


    // const bit = new BitTessokuA06(n);
    // for(let i =0; i < n; i++) {
    //     bit.update(i, as[i]);
    // }
    //
    // for(let i = 0; i < q; i++) {
    //     const [l, r] = stdins[i + 2].split(" ").map(Number);
    //     console.log(bit.query(r - 1) - bit.query(l - 2));
    // }
}



mainTessokuA06();
