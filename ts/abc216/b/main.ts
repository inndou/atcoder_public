
const main = () => {
	const n = require("fs").readFileSync("/dev/stdin", "utf8");
	// const n = "3\n" +
	// 	"tanaka taro\n" +
	// 	"sato hanako\n" +
	// 	"tanaka taro\n"

	const ns: string[] = n.split("\n");
	const object: Record<string, number> = {};
	ns.forEach(n => {
		const [s, t] = n.split(" ");
		const key = `${s}:${t}`;
		if(key in object) {
			object[key]++;
		} else {
			object[key] = 1;
		}
	})

	for(const hoge in object) {
		if(object[hoge] > 1) {
			console.log("Yes")
			return;
		}
	}

	console.log("No")
}

main();
