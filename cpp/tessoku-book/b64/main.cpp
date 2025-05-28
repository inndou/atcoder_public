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
	    graphs[a].push_back(make_pair(b, c));
	    graphs[b].push_back(make_pair(a, c));
	}

    priority_queue<pair<int, int>> que;
    vector<int> dists(n, numeric_limits<int>::max());
    vector<bool> visited(n, false);

    que.push(make_pair(0, 0));
    dists[0] = 0;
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
            tie(neighbor_dist, neighbor_node) = tmps;

            // 距離
            
        }



    }










}

