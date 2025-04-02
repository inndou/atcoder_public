#include <cstdint>
#include <iostream>

int main() {
	int n;
	std::cin >> n;

	if(n == 0) {
		std::cout << 2 << std::endl;
	} else if(n == 1) {
		std::cout << 1 << std::endl;
	} else {
		int64_t l_prev2 = 2;
		int64_t l_prev1 = 1;
		int64_t l = 0;
		for(int i = 2; i <= n; i++) {
			l = l_prev1 + l_prev2;
			l_prev2 = l_prev1;
			l_prev1 = l;
		}
		std::cout << l << std::endl;
	}
}

