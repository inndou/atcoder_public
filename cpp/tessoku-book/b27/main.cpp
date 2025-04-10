#include <iostream>

int lcm(int x, int y) {
   if(x == 0) {
     return y;
   } else {
     return lcm(y / x, x);
   }
}


int main() {
	 int a, b;
	 std::cin >> a, b;

     long long ans = lcm(a, b);
     std::cout << ans << std::endl;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }



}

