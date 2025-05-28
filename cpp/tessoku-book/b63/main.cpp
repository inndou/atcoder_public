#include <iostream>
#include <limits>
#include <queue>
#include <vector>
#include <tuple>

int main()
{
    // int n;
    // std::cin >> n;
    int r, c, sy, sx, gy, gx;
    std::cin >> r >> c;
    std::cin >> sy >> sx;
    std::cin >> gy >> gx;
    std::vector<std::vector<char>> maps(r, std::vector<char>(c));
    for (int i = 0; i < r; i++)
    {
        for (int j = 0; j < c; j++)
        {
            std::cin >> maps[i][j];
        }
    }

    std::queue<std::pair<int, int>> queue;
    queue.emplace(sy - 1, sx - 1);
    std::vector<std::vector<int>> dists(r, std::vector<int>(c, std::numeric_limits<int>::max()));
    dists[sy - 1][sx - 1] = 0;

    int ys[4] = {-1, 0, 1, 0};
    int xs[4] = {0, 1, 0, -1};

    while (queue.empty() == false)
    {
        int y, x;
        std::tie(y, x) = queue.front();
        queue.pop();
        int dist = dists[y][x];

        if (y == gy - 1 && x == gx - 1) {
            std::cout << dist << std::endl;
            return 0;
        }

        for (int i = 0; i < 4; i++) {
            int x_neighbor = xs[i] + x;
            int y_neighbor = ys[i] + y;

            // 範囲外
            // なし

            // 探索済み
            if (dists[y_neighbor][x_neighbor] != std::numeric_limits<int>::max()) {
                continue;
            }

            // 壁
            if (maps[y_neighbor][x_neighbor] == '#') {
                continue;
            }

            dists[y_neighbor][x_neighbor] = dist + 1;
            queue.emplace(y_neighbor, x_neighbor);
        }
    }
}

	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }

