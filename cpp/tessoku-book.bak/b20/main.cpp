#include <vector>
#include <iostream>
#include <tuple>
#include <limits>

int main() {
    std::string s, t;
    std::cin >> s >> t;

    std::vector<std::vector<int> > grids(s.size() + 2, std::vector<int>(t.size() + 2, 0));
    for (int i = 1; i < s.size() + 2; i++) {
        for (int j = 1; j < s.size() + 2; j++) {
            if (s[i] == t[j]) {
                grids[i][j] = std::max(
                    std::max(grids[i - 1][j], grids[i][j - 1]), grids[i - 1][j - 1] + 1);
            } else {
                grids[i][j] = std::max(
                    std::max(grids[i - 1][j], grids[i][j - 1]), grids[i - 1][j - 1]);
            }
        }
    }
    std::cout << grids[s.size()][t.size()] << std::endl;
}
