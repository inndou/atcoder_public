#include <iostream>

int main() {
	int n, k;
	std::cin >> n >> k;

	long ans = 0;
    for(int i = 1; i <= n; i++) {
		for(int j = 1; j <= n; j++)
		{
			int l = k - (i + j);
			if (l >= 1 && l <= n) {
				ans++;
			}
		}
    }
   	std::cout << ans << std::endl;
}

