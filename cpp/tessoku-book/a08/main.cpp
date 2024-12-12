
#include <iostream>
#include <vector>

int main() {
    int h, w, q;
    std::cin >> h >> w;

    for(int i = 0; i < h + 1; i++)
    {
        std::vector<int> dist_tmps(w + 1, 0);
        dist_tmps[0] = 0;
        for(int j = 0; j < w + 1; j++) {
            int x;
            std::cin >> x;
            dist_tmps[j] = dist_tmps[j - 1] + x;
        }
    }
    std::vector<std::vector<int>> dists(h + 1);
    for(int j = 1; j < w + 1; j++)
    {
        for(int i = 1; i < h + 1; i++)
        {
            dists[i][j]

        }

    }

    std::cin >> q;
    for(int i = 0; i < q; i++)
    {
        int a, b, c, d;
        std::cin >> a >> b >> c >> d;

        std::cout << dists[c][d] - dists[a][b] << std::endl;
    }
}




