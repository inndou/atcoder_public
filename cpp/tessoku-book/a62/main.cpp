#include <iostream>
#include <vector>
#include <tuple>

bool dfs(int node_start, int node_cur, int depth, std::vector<std::vector<int>> &maps, int m, std::vector<bool> &visiteds)
{
    // 再帰完了条件
    if(maps.at(node_cur).size() == 0)
    {
        return false;
    }
    if(node_cur == node_start && depth == m)
    {
        std::cout << "The graph is connected." << std::endl;
        return true;
    }
    if(visiteds[node_cur] == true)
    {
        return false;
    }
    visiteds[node_cur] = true;
    if(depth == m)
    {
        return false;
    }


    for(std::size_t i = 0; i < maps.at(node_cur).size(); i++)
    {
        bool result;
        result = dfs(node_start, maps.at(node_cur).at(i), depth + 1, maps, m, visiteds);

        if(result == true)
        {
            return true;
        }
    }

    return false;
}

int main()
{
    int n, m;
    std::cin >> n >> m;

    std::vector<std::vector<int>> maps(n);
    int node_start = 0;
    for(int i = 0; i < m; i++)
    {
        int a, b;
        std::cin >> a >> b;

        if(i == 0)
        {
            node_start = a - 1;
        }

        maps.at(a - 1).push_back(b - 1);
        maps.at(b - 1).push_back(a - 1);
    }

    std::vector<bool> visiteds(n, false);
    bool result = dfs(node_start, node_start, 0, maps, m, visiteds);

    if(result == false)
    {
        std::cout << "The graph is not connected." << std::endl;
    }
}











