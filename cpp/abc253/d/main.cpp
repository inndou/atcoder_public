#include <iostream>
#include <numeric>
using namespace std;

int main() {
	long n, a, b;
	cin >> n >> a >> b;

	long ab = std::lcm(a, b);
	long a_num = n / a;
	long b_num = n / b;
	long ab_num = n / ab;
	long ans = (n * (n + 1) - a * a_num * (a_num + 1) - b * b_num * (b_num + 1) + ab * ab_num * (ab_num + 1)) / 2;

	cout << ans << endl;

}

