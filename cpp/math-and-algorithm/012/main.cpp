#include <iostream>

int main() {
	 long n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }
     bool is_prime = true;
     for (long i = 2; i * i <= n; i++) {
         if(n % i == 0) {
             is_prime = false;
             break;
         }
     }
     if(is_prime) {
         std::cout << "Yes" << std::endl;
     } else {
         std::cout << "No" << std::endl;
     }



}

