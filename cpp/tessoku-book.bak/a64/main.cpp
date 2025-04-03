#include <iostream>
#include <vector>
#include <tuple>
#include <queue>
#include <limits>


int main()
{
    long n, m;
    std::cin >> n >> m;


    std::vector<std::vector<std::pair<long, long>>> maps(n);
    for(long i = 0; i < m; i++)
    {
        long a, b, c;
        std::cin >> a >> b >> c;
        maps[a - 1].emplace_back(b - 1, c);
        maps[b - 1].emplace_back(a - 1, c);
    }

    std::vector<long> dists(n);
    for(long i = 0; i < n; i++) dists[i] = std::numeric_limits<long>::max();
    dists[0] = 0;
    std::priority_queue<std::pair<long, long>, std::vector<std::pair<long, long>>, std::greater<>> que;
    que.emplace(0, 0);

    while (que.empty() == false)
    {
        long node, dist;
        std::tie(dist, node) = que.top();
        que.pop();

        if (dist > dists[node]) {
            continue;
        }

        for(std::pair<long, long> node_values : maps.at(node))
        {
            long node_neighbor, dist_neighbor;
            std::tie(node_neighbor, dist_neighbor) = node_values;

            if(dist + dist_neighbor > dists[node_neighbor])
            {
                continue;
            }

            dists[node_neighbor] = dist + dist_neighbor;
            que.emplace(dist + dist_neighbor, node_neighbor);
        }
    }

    for(long dist: dists)
    {
        std::cout << dist << std::endl;
    }
}














