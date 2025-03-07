#include <iostream>

int main() {
	// int n;
	// std::cin >> n;
	int a, b;
	std::cin >> a >> b;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

    for(int i = a; i <= b; i++) {
      if( 100 % i == 0) {
        std::cout << "Yes" << std::endl;
        return 0;
      }
    }
    std::cout << "No" << std::endl;
}

