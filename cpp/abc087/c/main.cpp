#include <iostream>
#include <vector>

int main() {
	int n;
	std::cin >> n;
	std::vector<std::vector<int>> maps;
	for(int i = 0; i < 2; i++) {
		std::vector<int> min_maps;
		for(int j = 0; j < n; j++) {
			int a;
			std::cin >> a;
			min_maps.push_back(a);
		}
		maps.push_back(min_maps);
	}


	// 曲がる箇所
	int max = 0;
	for(int i = 0; i < n; i++) {
		int sum = 0;
		const std::vector<int>& upper_maps = maps.at(0);
		for(int j = 0; j <= i; j++) {
			sum += upper_maps[j];
		}
		const std::vector<int>& lower_maps = maps.at(1);
		for(int j = i; j < n; j++) {
			sum += lower_maps[j];
		}
		max = std::max(max, sum);
	}
	std::cout << max << std::endl;
}

