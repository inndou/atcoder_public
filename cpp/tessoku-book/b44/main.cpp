#include <iostream>
#include <vector>
#include <numeric>

int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
     std::vector<std::vector<int>> grid(n, std::vector<int>(n));
	 for(int i = 0; i < n; i++) {
	     for(int j = 0; j < n; j++) {
              std::cin >> grid[i][j];
         }
     }

     std::vector<int> x_s(n);
     std::iota(x_s.begin(), x_s.end(), 0);
     int q;
	 std::cin >> q;
	 for(int i = 0; i < q; i++) {
         int query, x, y;
         std::cin >> query >> x >> y;
         if(query == 1) {
             std::swap(x_s[x - 1], x_s[y - 1]);
         } else if(query == 2) {
             std::cout << grid[x_s[x - 1]][y - 1] << std::endl;
         }
     }
}

