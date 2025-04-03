
const mainPast202004OpenG = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins  = stdin.split("\n");
	const q = Number(stdins[0]);

	const queue = new Queue<string>();
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].split(" ");

		if(queries[0] === "1") {
			const c = queries[1];
			const x = queries[2];

			for(let j = 0; j < x; j++) {
				queue.enqueue(c)
			}

		} else if(queries[0] === "2") {
			const d = queries[1];

			const dists : Record<string, number> = {};
			for(let j = 0; j < d; j++) {
				const c = queue.dequeue();
				if(typeof c === "undefined") {
					break;
				} else {
					dists[c] ??= 0;
					dists[c]++;
				}
			}

			let ans = 0;
			for(const [c, num] of Object.entries(dists)) {
				ans += num ** 2;
			}

			console.log(ans);
		}
	}
}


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

mainPast202004OpenG();


