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

     // 3, 5, 7
     // 15, 21, 35
     // 105
     long ans = (n / 3) + (n / 5) + (n / 7);
     ans = ans - (n / 15) - (n / 21) - (n / 35);
     ans = ans + (n / 105);
     std::cout << ans << std::endl;





}

