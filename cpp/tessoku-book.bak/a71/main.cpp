#include <iostream>
#include <vector>
#include <algorithm>

int main() {
	int n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	std::vector<int> as(n);
	for(int i = 0; i < n; i++) {
		std::cin >> as[i];
	}
	std::vector<int> bs(n);
	for(int i = 0; i < n; i++) {
		std::cin >> bs[i];
	}

    std::sort(as.begin(), as.end());
    std::sort(bs.begin(), bs.end());
    std::reverse(bs.begin(), bs.end());

    long ans = 0;
    for(int i = 0; i < n; i++) {
        ans += as[i] * bs[i];
    }

    std::cout << ans;
}

