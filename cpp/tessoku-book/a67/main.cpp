#include <iostream>
#include <vector>
#include <map>
#include <queue>

int main()
{
    int n, m;
    std::cin >> n >> m;

    std::vector<std::map<int, int>> graphs(n);
    for(int i = 0; i < m; i++)
    {
        int a, b ,c;
        std::cin >> a >> b >> c;
        graphs[a - 1][b - 1] = c;
        graphs[b - 1][a - 1] = c;
    }

    std::vector<bool> visited(n);
    visited[0] = true;
    int visited_count = 1;
    std::priority_queue<std::pair<int, int>, std::vector<std::pair<int, int>>, std::greater<std::pair<int,int>>> que;

    for(const auto& [neighbor_node, neighbor_priority] : graphs.at(0))
    {
        que.emplace(neighbor_priority, neighbor_node);
    }

    int ans = 0;
    while (visited_count < n)
    {
        int node, priority;
        std::tie(priority, node) = que.top();
        que.pop();

        if(visited[node])
        {
            continue;
        }
        visited[node] = true;
        visited_count++;

        ans += priority;

        for(const auto& [neighbor_node, neighbor_priority] : graphs.at(node))
        {
            que.emplace(neighbor_priority, neighbor_node);
        }
    }

    std::cout << ans << std::endl;
}



// struct UnionFind
// {
// private:
//     std::vector<int> _root_node_sizes;
//     std::vector<int> _node_root_nodes;
//
//
// public:
//     explicit UnionFind(int n)
//     {
//         this->_root_node_sizes.assign(n, 1);
//         this->_node_root_nodes.assign(n, -1);
//     }
//
//
//     int find(int x)
//     {
//         if(this->_node_root_nodes[x] == -1)
//         {
//             return x;
//         }
//
//         int node = x;
//         std::vector<int> nodes;
//         while (this->_node_root_nodes[node] != -1)
//         {
//             nodes.push_back(node);
//             node = this->_node_root_nodes[node];
//         }
//
//         return node;
//     }
//
//
//     bool unite(int x, int y)
//     {
//         int root_x = this->find(x);
//         int root_y = this->find(y);
//
//         if(root_x == root_y)
//         {
//             return false;
//         }
//
//         if(this->_root_node_sizes[root_x] < this->_root_node_sizes[root_y])
//         {
//             std::swap(root_x, root_y);
//         }
//
//         // root_yが小さい
//         this->_node_root_nodes[root_y] = root_x;
//         this->_root_node_sizes[root_x] += this->_root_node_sizes[root_y];
//
//         return true;
//     }
//
//     bool isUnited(int x, int y)
//     {
//         if(this->find(x) == this->find(y))
//         {
//             return true;
//         }
//         return false;
//     }
// };
//
//
// int main()
// {
//     int n, m;
//     std::cin >> n >> m;
//     int a[m], b[m], c[m];
//     std::vector<std::pair<int, int>> orders(m);
//     for(int i = 0; i < m; i++)
//     {
//         std::cin >> a[i] >> b[i] >> c[i];
//         orders[i].first = c[i];
//         orders[i].second = i;
//     }
//
//     std::sort(orders.begin(), orders.end());
//
//     UnionFind union_find(n);
//     int ans = 0;
//     for(int i = 0; i < m; i++)
//     {
//         int key = orders[i].second;
//         if(union_find.isUnited(a[key] - 1, b[key] - 1) == false)
//         {
//             union_find.unite(a[key] - 1, b[key] - 1);
//             ans += orders[i].first;
//         }
//     }
//
//     std::cout << ans << std::endl;
// }

























