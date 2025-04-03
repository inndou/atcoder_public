#include <iostream>
#include <vector>

int main() {
    int n;
    std::cin >> n;
    int size = 1600;
    // int size = 7;

    std::vector<std::vector<int> > grids(size + 2, std::vector<int>(size + 2, 0));
    for (int i = 0; i < n; i++) {
        int a, b, c, d;
        std::cin >> a >> b >> c >> d;
        a++;
        b++;
        c++;
        d++;
        grids[a][b]++;
        grids[a][d]--;
        grids[c][b]--;
        grids[c][d]++;
    }

    std::vector<std::vector<int> > cums(size + 1, std::vector<int>(size + 1, 0));
    for (int i = 1; i <= size; i++) {
        for (int j = 1; j <= size; j++) {
            cums[i][j] = cums[i][j - 1] + grids[i][j - 1];
        }
    }
    for (int j = 1; j <= size; j++) {
        for (int i = 1; i <= size; i++) {
            cums[i][j] = cums[i - 1][j] + cums[i][j];
        }
    }

    int ans = 0;
    for (int i = 1; i <= size; i++) {
        for (int j = 1; j <= size; j++) {
            if (cums[i][j] > 0) {
                ans += 1;
            }
        }
    }

    std::cout << ans << std::endl;
}
