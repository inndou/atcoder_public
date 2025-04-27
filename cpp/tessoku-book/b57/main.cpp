#include <iostream>
#include <string>
#include <vector>

int main() {
	// int n;
	// std::cin >> n;
	 int n, k;
	 std::cin >> n >> k;
	 int as[n];
	for(int i = 1; i <= n; i++) {
        std::string s = std::to_string(i);
        long long digit_sum = 0;
        for(int j = 0; j < s.size(); j++) {
            digit_sum += s[j] - '0';
        }
        as[i] = i - digit_sum;
    }


    int LEVEL = 3;
    std::vector<std::vector<int>> dps(LEVEL, std::vector<int>(n, 0));
    for(int i = 0; i < n; i++) {
        dps[0][i] = as[i + 1];
    }

    for(int i = 1; i < LEVEL; i++) {
        for(int j = 0; j < n; j++) {
            // dps[i][j] = dps[i - 1][dps[i - 1][j]];
            std::string s = std::to_string(dps[i - 1][dps[i - 1][j]]);
            long long digit_sum = 0;
            for(int j = 0; j < s.size(); j++) {
                digit_sum += s[j] - '0';
            }
            dps[i][j]  = i - digit_sum;
        }
    }

   for(int j = 0; j < n; j++) {
       int ans = 0;
       for(int i = 0; i < LEVEL; i++) {
           if(((k >> i) & 1) == 1) {
               ans = dps[i][j];
           }
       }
       std::cout << ans << std::endl;
   }
}

