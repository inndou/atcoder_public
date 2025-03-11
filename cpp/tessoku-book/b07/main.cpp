#include <iostream>
#include <vector>

int main() {
	 int t, n;
	 std::cin >> t >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
     std::vector<int> dists(t + 1);
	 for(int i = 0; i < n; i++) {
        int l, r;
	 	std::cin >> l >> r;
        dists[l]++;
        dists[r]--;
	 }

         int num = 0;
	for(int i = 0; i < t; i++) {
        num += dists[i];
        std::cout << num << std::endl;
    }

}

