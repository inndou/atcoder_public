#include <iostream>
#include <numeric>
using namespace std;


int main() {
	long a, b, c, d;
	cin >> a >> b >> c >> d;

	long rest = 0;
	// 2 について
	rest += b / c - (a - 1) / c;
	rest += b / d - (a - 1) / d;
	rest -= b / lcm(c, d) - (a - 1) / lcm(c, d); // 最小公倍数

	long ans = b - a + 1 - rest;
	cout << ans << endl;

	return 0;
}

