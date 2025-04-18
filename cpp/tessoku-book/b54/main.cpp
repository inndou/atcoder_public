#include <iostream>
#include <map>

long long factorial(long long n) {
    if(n < 1) return 0;
    return n + factorial(n - 1);
}


int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	 int as[n];
	 for(int i = 0; i < n; i++) {
	 	std::cin >> as[i];
	 }

     std::map<int, int> num_map;
	 for(int i = 0; i < n; i++) {
//         if(num_map.contains(as[i])) {
         if(num_map.count(as[i]) > 0) {
            num_map[as[i]]++;
         } else {
             num_map[as[i]] = 1;
         }
     }

     long long ans = 0;
     for(auto [key, value] : num_map) {
//         std::cout << key << ' ' << value << std::endl;
//         std::cout << factorial(value - 1) << std::endl;
         ans += factorial(value - 1);
     }

     std::cout << ans << std::endl;
}






