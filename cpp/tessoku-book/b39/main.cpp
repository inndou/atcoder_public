#include <iostream>
#include <vector>
#include <tuple>
#include <queue>

int main() {
	// int n;
	// std::cin >> n;
	int n, d;
	std::cin >> n >> d;
//     std::vector<std::pair<int, int>> xys(n,std::pair<int,int>(0, 0));
     std::vector<std::vector<int>> xys(d, std::vector<int>());
//    std::priority_queue<std::pair<int, int>, std::vector<std::pair<int, int>>> que;
	for(int i = 0; i < d; i++) {
        int x, y;
	 	std::cin >> x >> y; // x day y money
        xys[x - 1].push_back(y);
	}

    std::priority_queue<std::pair<int, int>, std::vector<std::pair<int, int>>> que;
    int ans = 0;
    for(int day = 0; day < d; day++) {
        for(auto y: xys[day]) {
            que.push({y, day});
        }

        if(que.empty()) break;

        int y, x;
        std::tie(y, x) = que.top();
        que.pop();
        ans += y;
//        std::cout << y << std::endl;
    }
    std::cout << ans << std::endl;
}

