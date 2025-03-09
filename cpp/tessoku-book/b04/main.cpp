#include <iostream>
#include <bitset>

int main() {
	 std::string n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

    std::bitset<8> bits(n);
    std::cout << bits.to_ulong() << std::endl;
}

