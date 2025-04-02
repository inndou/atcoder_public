#include <iostream>
#include <vector>

int main() {
	 int n;
	 std::cin >> n;
	int max = 1500;
	// int max = 7;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
     std::vector<std::vector<int>> dists(max, std::vector<int>(max, 0));
	 for(int i = 0; i < n; i++) {
          int x, y;
	 	  std::cin >> x >> y;
          dists[x - 1][y - 1]++;
	 }

     std::vector<std::vector<int>> cums(max + 1, std::vector<int>(max + 1, 0));
	 for(int i = 1; i <= max; i++) {
	 	  for(int j = 1; j <= max; j++) {
              cums[i][j] = cums[i][j - 1]+ dists[i - 1][j - 1];
          }
     }
	 for(int j = 1; j <= max; j++) {
	     for(int i = 1; i <= max; i++) {
             cums[i][j] = cums[i][j] + cums[i - 1][j];
         }
     }

	 int q;
	 std::cin >> q;
	 for(int i = 0; i < q; i++) {
        int a, b, c, d;
	 	std::cin >> a >> b >> c >> d;

	 	std::cout << (cums[c][d] - cums[a - 1][d] - cums[c][b - 1] + cums[a - 1][b - 1]) << std::endl;
	 }
}

