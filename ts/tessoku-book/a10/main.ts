
class SegmentTreeTessokuA10 {
    #_trees: number[];
    #_leafSize: number;

    constructor(n: number) {
        this.#_leafSize = 1;
        while(this.#_leafSize < n) {
            this.#_leafSize *= 2;
        }
        this.#_trees = Array(this.#_leafSize * 2).fill(0)
    }

    public update(leafPos: number, leafValue: number) {
        let childPos = leafPos + this.#_leafSize;
        this.#_trees[childPos] = leafValue;

        while (childPos > 1) {
            let parentPos = Math.floor(childPos / 2);

            const childLeftPos = parentPos * 2;
            const childRightPos = parentPos * 2 + 1;
            this.#_trees[parentPos] = Math.max(
                this.#_trees[childLeftPos],
                this.#_trees[childRightPos]
            )

            childPos = parentPos;
        }
    }

    public query(
        leafLeftPos: number,
        leafRightPos: number,
        segmentRootPos: number,
        segmentLeftPos: number,
        segmentRightPos: number,
    ): number {
        // 全部含む
        if(leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
            return this.#_trees[segmentRootPos];
        }

        // 全部含まない
        if(leafRightPos <= segmentLeftPos || segmentRightPos <= leafLeftPos ) {
            return 0;
        }

        const segmentMidPos = Math.floor((segmentLeftPos + segmentRightPos) / 2);
        const leafLeftValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2, segmentLeftPos, segmentMidPos);
        const leafRightValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2 + 1, segmentMidPos, segmentRightPos);
        return Math.max(leafLeftValue, leafRightValue);
    }

    getTrees(): number[] {
        return this.#_trees
    }

    getLeafSize(): number {
        return this.#_leafSize
    }
}


function mainTessokuA10() {
    const stdin = require('fs').readFileSync("/dev/stdin", "utf-8")
    const stdins = stdin.split("\n");
    const [n] = stdins[0].split(" ").map(Number);
    const as = stdins[1].split(" ").map(Number);

    // セグ木
    const st = new SegmentTreeTessokuA10(n);
    for(let i = 0; i < n; i++) {
        st.update(i, as[i]);
    }

    // console.log(as)
    // console.log(st.getTrees())

    const [d] = stdins[2].split(" ").map(Number);
    for(let i = 0; i < d; i++) {
        const [l, r] = stdins[3 + i].split(" ").map(Number);
        const left = st.query(0, l - 1, 1, 0, st.getLeafSize());
        const right = st.query(r , st.getLeafSize(), 1, 0, st.getLeafSize());
        // console.log(left); console.log(right);
        console.log(Math.max(left, right));
    }



    // 累積和
    // const cums_lefts: number[] = Array(n + 1).fill(0);
    // const cums_rights: number[] = Array(n + 1).fill(0);
    // for(let i = 1; i <= n; i++) {
    //     cums_lefts[i] = Math.max(cums_lefts[i - 1], as[i - 1]);
    // }
    // for(let i = n - 1; i >= 0; i--) {
    //     cums_rights[i] = Math.max(cums_rights[i + 1], as[i]);
    // }

    // console.log(as)
    // console.log(cums_lefts)
    // console.log(cums_rights)

    // const [d] = stdins[2].split(" ").map(Number);
    // for(let i = 0; i < d; i++) {
    //     const [l, r] = stdins[3 + i].split(" ").map(Number);
    //     console.log(Math.max(cums_lefts[l - 1], cums_rights[r]));
    // }
}

mainTessokuA10();




