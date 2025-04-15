#include <iostream>
#include <vector>


int main() {
	// int n;
	// std::cin >> n;
	 int x, y;
	 std::cin >> x >> y;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

    std::vector<std::pair<int, int>> xys;
    xys.push_back(std::make_pair(x, y));
    while (x != y) {
        if(x > y) {
            x = x - y;
        } else {
            y = y - x;
        }
        xys.push_back(std::make_pair(x, y));
    }

    std::cout << xys.size() - 1 << std::endl;
    for (int i = xys.size() - 2; i >= 0; i--) {
        std::cout << xys[i].first << " " << xys[i].second << std::endl;
    }







}

