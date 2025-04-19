#include <iostream>
#include <vector>

int main() {
	// int n;
	// std::cin >> n;
	 int n, m;
	 std::cin >> n >> m;
     std::vector<int> absents(n, 0);
	 for(int i = 0; i < m; i++) {
         int a;
	 	 std::cin >> a;
        absents[a - 1] += 1;
	 }

     for(int i = 0; i < n; i++) {
         std::cout << m - absents[i] << '\n';
     }



}

