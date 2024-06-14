
const abc213b = () => {
	const input = require("fs").readFileSync("/dev/stdin", "utf8");
	const inputs = input.split("\n");
	const n = inputs[0];
	const a = inputs[1];
	// const n = "6";
	// const a = "1 123 12345 12 1234 123456";

	const as = a.split(" ");
	const anss = as.map((value: string, key: number) => ({key: key, value: value}))
	.sort((a: any, b: any) => (Number(b.value) - Number(a.value)));

	console.log(anss[1].key + 1);
}

// 一番ok
abc213b();




