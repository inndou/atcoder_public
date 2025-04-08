#include <iostream>
#include <vector>

int main() {
	// int n;
	// std::cin >> n;
	int h, w;
	std::cin >> h >> w;

    std::vector<std::vector<int>> grids(h + 1, std::vector<int>(w + 1, 0));
	// for(int i = 1; i < h + 1; i++) {
	// 	for(int j = 1; j < w + 1; j++) {
	// 	 	std::cin >> grids[i - 1][j - 1];
 //        }
	// }
    grids[0][1] = 1;
    int mod = 1000000007;

    for(int i = 1; i < h + 1; i++) {
        for(int j = 1; j < w + 1; j++) {
            // grids[i][j] = (grids[i - 1][j] + grids[i][j - 1] + grids[i - 1][j - 1]);
            grids[i][j] = (grids[i - 1][j] + grids[i][j - 1]) % mod;
        }
    }

    std::cout << grids[h][w] << std::endl;
}

