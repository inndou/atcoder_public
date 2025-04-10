#include <iostream>

long long power(long long a, long long b, long mod) {
    a = a % mod;
    long long result = 1;
    for(int i = 0; i < 60; i++) {
    	if(((b >> i) & 1) == 1) {
             result = (result * a) % mod;
        }
        a = (a * a) % mod;
    }
    return result;
}


int main() {
	// int n;
	// std::cin >> n;
	 long a, b;
	 std::cin >> a >> b;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }
	long mod = 1000000007;
	std::cout << power(a, b, mod) << std::endl;
}

