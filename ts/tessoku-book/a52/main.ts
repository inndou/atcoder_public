
class Queue {
	#_inputs: number[] = [];
	#_outputs: number[] = [];

	constructor() {
	}

	public enque(n: number): void{
		this.#_inputs.push(n);
	}

	public deque(): number | null {
		if(this.#_outputs.length === 0) {
			if(this.#_inputs.length === 0) {
				return null;
			} else {
				while (this.#_inputs.length > 0) {
					const value = this.#_inputs.pop();
					if(typeof value !== "undefined") {
						this.#_outputs.push(value);
					}
				}
			}
		}

		const value = this.#_outputs.pop();
		if(typeof value !== "undefined") {
			return value;
		} else {
			return null;
		}
	}

	public top() {
		if(this.#_outputs.length === 0) {
			if(this.#_inputs.length === 0) {
				return null;
			} else {
				while (this.#_inputs.length > 0) {
					const value = this.#_inputs.pop();
					if(typeof value !== "undefined") {
						this.#_outputs.push(value);
					}
				}
			}
		}
		return this.#_outputs[this.#_outputs.length - 1];
	}
}

const mainTessokuA52 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0].trim());
//	const [n, m] = stdins[0].split(" ").trim().map(Number);
//	const as = stdins[0].trim().split(" ");
//	let as = [];
	const queue = new Queue()
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ");

		if(queries[0] === '1') {
			const x = queries[1]
			queue.enque(x);
		} else if(queries[0] === '2') {
			console.log(queue.top());
		} else {
			queue.deque();
		}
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
