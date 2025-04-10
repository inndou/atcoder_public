#include <iostream>
#include <vector>

int main() {
	// int n;
	// std::cin >> n;
	 int n, k;
	 std::cin >> n >> k;
	 int as[k];
	 for(int i = 0; i < k; i++) {
	 	std::cin >> as[i];
	 }

     std::vector<int> dps(n + 1, false);
     for(int i = 0; i <= n; i++) {
         for(int j = 0; j < k; j++) {
             if(dps[i] == false && i + as[j] <= n) {
                 dps[i + as[j]] = true;
             }
//             if(i - as[j] >= 0 && dps[i - as[j]] == false) {
//                 dps[i] = true;
//             }
         }
     }

     if(dps[n] == true) {
         std::cout << "First" << std::endl;
     } else {
         std::cout << "Second" << std::endl;
     }
}

