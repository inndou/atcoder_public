// #include <iostream>
#include <bits/stdc++.h>
using namespace std;

int main() {
	// int n;
	// std::cin >> n;
	int n, m;
	cin >> n >> m;
    vector<vector<pair<int, int>>> graphs(n, vector<pair<int, int>>());
	for(int i = 0; i < m; i++) {
	    int a, b, c;
		cin >> a >> b >> c;
	    a--;b--;
	    graphs[a].emplace_back(make_pair(b, c));
	    graphs[b].emplace_back(make_pair(a, c));
	}

    priority_queue<pair<int, int>> que;
    vector<int> dists(n, numeric_limits<int>::max());
    vector<bool> visited(n, false);
    vector<int> prevs(n);

    que.emplace(0, 0);
    dists[0] = 0;
    prevs[0] = -1;
    while(!que.empty()) {
        int dist, node;
        tie(dist, node) = que.top();
        que.pop();

        if (visited[node]) {
            continue;
        }
        visited[node] = true;

        for (pair<int, int> tmps : graphs[node]) {
            int neighbor_dist, neighbor_node;
            tie(neighbor_node, neighbor_dist) = tmps;

            // 距離
            if (dists[neighbor_node] < -dist + neighbor_dist) {
                continue;
            }

            que.emplace(-(-dist + neighbor_dist), neighbor_node);
            dists[neighbor_node] = -dist + neighbor_dist;
            prevs[neighbor_node] = node;
        }
    }

    vector<int> ans;
    int i = n - 1;
    while (prevs[i] != -1) {
        ans.push_back(i + 1);
        i = prevs[i];
    }
    ans.push_back(1);

    reverse(ans.begin(), ans.end());
    for (int i = 0; i < ans.size(); i++) {
        cout << ans[i] << " ";
    }
    cout << endl;
}

