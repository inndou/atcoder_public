#include <iostream>
#include <vector>
#include <limits>
#include <tuple>
#include <cmath>
#include <iomanip>

int main() {
	int n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
    std::vector<std::pair<int, int>> xys(n);
	for(int i = 0; i < n; i++) {
		int x, y;
		std::cin >> x >> y;
        xys[i].first = x;
        xys[i].second = y;
	}


    std::vector<std::vector<double>> dps((1 << n), std::vector<double>(n, std::numeric_limits<int>::max()));
    dps[0][0] = 0;
    for(int i = 0; i < (1 << n); i++) { // from
    	for(int j = 0; j < n; j++) { // from
    		for(int k = 0; k < n; k++) { // to
                if(j == k) { // 同じ
                    continue;
                }
    			if (((i >> k) & 1) == 1) {
                    continue;
    			}
                // if(dps[i][j] == std::numeric_limits<int>::max()) {
                //   	continue;
                // }
                int j_x, j_y;
				std::tie(j_x, j_y) = xys[j];
                int k_x, k_y;
				std::tie(k_x, k_y) = xys[k];
    			// int w = i << k;
    			// int v = i + (1 << k);
                dps[i + (1 << k)][k] = std::min(
                    static_cast<double>(dps[i + (1 << k)][k]),
					dps[i][j] + std::sqrt(
                        std::pow(j_x - k_x, 2) + std::pow(j_y - k_y, 2)
                    )
                );
            }
        }
    }

	std::cout << std::fixed << std::setprecision(10);
    std::cout << dps[(1 << n) - 1][0] << std::endl;
}

