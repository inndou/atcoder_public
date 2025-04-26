#include <iostream>
#include <vector>
#include <algorithm>
#include <limits>

int main() {
	// int n;
	// std::cin >> n;
	int n, m;
	std::cin >> n >> m;
	std::vector<int> dists(n, 0);
	for(int i = 0; i < m; i++) {
        int a, b;
		std::cin >> a >> b;
        dists[a - 1]++;
        dists[b - 1]++;
	}

    int max = std::numeric_limits<int>::min();
    int ans = 0;
    for(int i = 0; i < n; i++) {
        if(max < dists[i]) {
            max = dists[i];
            ans = i;
        }
    }
    std::cout << ans + 1 << std::endl;
//    std::cout << std::endl;
//    std::sort(dists.begin(), dists.end());
//    for(int i = 0; i < n; i++) {
//        std::cout << dists[i] << " ";
//    }
//    std::cout << dists[dists.size() - 1] << std::endl;
}

