#include <iostream>
#include <queue>
#include <limits>


int main()
{
    int n, m;
    std::cin >> n >> m;

    std::vector<std::vector<int>> maps(n);
    for(int i = 0; i < m; i++)
    {
        int a, b;
        std::cin >> a >> b;

        maps.at(a - 1).push_back(b - 1);
        maps.at(b - 1).push_back(a - 1);
    }

    std::vector<int> dists(n, -1);
    std::queue<int> que;

    dists.at(0) = 0;
    que.push(0);

    while (que.empty() == false)
    {
        const int node = que.front();
        que.pop();
        int dist = dists.at(node);

        for(int neighbor_node : maps.at(node))
        {
            // 探索済み
            if(dists.at(neighbor_node) != -1)
            {
                continue;
            }

            que.push(neighbor_node);
            dists.at(neighbor_node) = dist + 1;
        }
    }

    for(int dist : dists)
    {
        std::cout << dist << std::endl;
    }
}














