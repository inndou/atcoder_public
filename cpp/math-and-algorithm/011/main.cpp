#include <iostream>
#include <vector>

int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

     std::vector<int> primes(0);
     for (int i = 2; i <= n; i++) {
         bool is_prime = true;
         for (int j = 2; j < i; j++) {
             if(i % j == 0) {
                 is_prime = false;
                 break;
             }
         }
         if(is_prime) {
             primes.push_back(i);
         }
     }

     for(int i = 0; i < primes.size(); i++) {
         std::cout << primes[i];
         if(i != primes.size() - 1) {
             std::cout << " ";
         }
     }
     std::cout << std::endl;


}

