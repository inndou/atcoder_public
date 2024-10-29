#include <iostream>

int main() {
	std::string a, b;
	std::cin >> a >> b;

	std::cout << stoi(a + b) * 2 << std::endl;
	// std::cout << static_cast<int>(a + b) << std::endl;
}

