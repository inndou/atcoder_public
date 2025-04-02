#include <bitset>
#include <iostream>

int main() {
	int n, x;
	std::bitset<20> X;
	std::cin >> n;
	std::cin >> x;
	X = x;

	// std::cout << n;

	int ans = 0;
	for(int i = 0; i < 20; i++) {
		int a;
		std::cin >> a;

		// std::cout << X.test(i);

		if(X.test(i)) {
			ans += a;
		}
	}

	std::cout << ans << std::endl;;
}

