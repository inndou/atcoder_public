#include <iostream>
#include <set>

int main() {

	 long n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
     std::set<long> anss;
	 for(long i = 1; i * i <= n; i++) {
         if(n % i == 0) {
             anss.insert(i);
             anss.insert(n / i);
         }
	 }
     for(auto ans: anss) {
         std::cout << ans << std::endl;
     }



}

