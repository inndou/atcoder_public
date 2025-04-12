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
    std::priority_queue<std::pair<int, int>, std::vector<std::pair<int, int>>> que;
	for(int i = 0; i < n; i++) {
//	 	std::cin >> xys[i].first >> xys[i].second;
        int x, y;
	 	std::cin >> x >> y;
        que.push({-y, x});
	}

    for(int time = 0; time < d; time++) {
        int time_from, money;
        std::tie(time_from, money) = que.top();
        if (time_from < time) {
            std::cout << money << std::endl;
            que.pop();
        }
    }
}

