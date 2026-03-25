// #include <iostream>
#include <bits/stdc++.h>
using namespace std;


void dfs(
    vector<vector<int>>& abs,
    vector<bool>& visiteds,
    int node,
    int step,
    vector<vector<int>>& graphs
    )
{
    // 再帰完了条件


    int step_neighbor = step;
    for (int neighbor_node : abs[node])
    {
        // 探索済み
        if (visiteds[neighbor_node] == true)
        {
            continue;
        }
        visiteds[neighbor_node] = true;
        step_neighbor++;
        graphs.at(step).push_back(step_neighbor);
        dfs(abs, visiteds, neighbor_node, step_neighbor, graphs);
    }
}


int main()
{
    // int n;
    // std::cin >> n;
    int n, m;
    std::cin >> n >> m;
    vector<vector<int>> abs(n, vector<int>());
    for (int i = 0; i < n - 1; i++)
    {
        int a, b;
        cin >> a >> b;
        a--;
        b--;
        abs.at(a).emplace_back(b);
        abs.at(b).emplace_back(a);
    }

    vector<vector<int>> graphs(n, vector<int>());
    vector<bool> visited(n, false);
    visited[0] = true;
    dfs(abs, visited, 0, 0, graphs);

    vector<int> nums(n, 0);
    for (int node = n - 1; node >= 0; node--) {
        int num_max = 0;
        bool found = false;
        for (int neighbor_node : graphs[node]) {
            num_max = max(nums[neighbor_node], num_max);
            found = true;
        }

        if (found) {
            nums[node] = num_max + 1;
        }
    }

    for (int node = 0; node < n; node++) {
        cout << nums[node];
        if (node != n - 1) {
            cout << ' ';
        }
    }
    cout << endl;
}
