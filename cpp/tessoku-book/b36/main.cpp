#include <iostream>

int main() {
	// int n;
	// std::cin >> n;
	 int n, k;
	 std::cin >> n >> k;
	 std::string s;
	 std::cin >> s;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

     int num_on = 0;
     for(int i = 0; i < s.size(); i++) {
         if(s[i] == '1') num_on++;
//         std::cout << s[i] << std::endl;
     }

     if(num_on % 2 == k % 2) {
         std::cout << "Yes" << std::endl;
     } else {
         std::cout << "No" << std::endl;
     }
}

