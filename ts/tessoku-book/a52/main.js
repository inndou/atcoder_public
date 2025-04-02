const mainTessokuA52 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const q = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].split(" ").trim().map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	let as = [];
    const queue = new Queue();
    for (let i = 0; i < q; i++) {
        const queries = stdins[i + 1].trim().split(" ");
        if (queries[0] === '1') {
            const x = queries[1];
            queue.push(x);
        }
        else if (queries[0] === '2') {
            console.log(queue.back());
        }
        else {
            queue.pop();
        }
    }
};
class Queue {
    #_queue = [];
    push(value) {
        this.#_queue.push(value);
    }
    pop() {
        const tmps = [];
        while (this.#_queue.length > 0) {
            const value = this.#_queue.pop();
            tmps.push(value);
        }
        this.#_queue = tmps; // TODO 付加がかかる
        return this.#_queue.pop();
    }
    front() {
        return this.#_queue[0];
    }
    back() {
        return this.#_queue[this.#_queue.length - 1];
    }
}
mainTessokuA52();
// class Queue<T> {
// 	#_input: T[] = [];
// 	#_output: T[] = [];
//
// 	/**
// 	 * @param value 値
// 	 */
// 	public enqueue(value: T): void {
// 		this.#_input.push(value);
// 	}
//
// 	/**
// 	 * @returns 値
// 	 */
// 	public dequeue(): T | undefined {
// 		if (this.#_output.length === 0) {
// 			// outputが空の場合、inputを逆順にしてoutputに渡す
// 			while (this.#_input.length > 0) {
// 				this.#_output.push(this.#_input.pop()!);
// 			}
// 		}
// 		return this.#_output.pop();
// 	}
//
// 	/**
// 	 * 先頭の値を削除しないで表示
// 	 * @returns 先頭の値
// 	 */
// 	public front(): T | undefined {
// 		if (this.#_output.length === 0) {
// 			// outputが空ならinputを逆順にしてoutputに移す
// 			while (this.#_input.length > 0) {
// 				this.#_output.push(this.#_input.pop()!);
// 			}
// 		}
// 		return this.#_output[this.#_output.length - 1];
// 	}
//
// 	/**
// 	 * 後尾の値を削除しないで表示
// 	 * @returns 値
// 	 */
// 	public back(): T | undefined {
// 		if (this.#_input.length > 0) {
// 			// inputがある場合
// 			return this.#_input[this.#_input.length - 1];
// 		} else if (this.#_output.length > 0) {
// 			// autputがある場合
// 			return this.#_output[0];
// 		}
// 		return undefined;
// 	}
//
// 	/**
// 	 * キューが空かどうか
// 	 * @returns
// 	 */
// 	public isEmpty(): boolean {
// 		return this.#_input.length === 0 && this.#_output.length === 0;
// 	}
//
// 	/**
// 	 * キューの要素数
// 	 * @returns
// 	 */
// 	public size(): number {
// 		return this.#_input.length + this.#_output.length;
// 	}
// }
//# sourceMappingURL=main.js.map