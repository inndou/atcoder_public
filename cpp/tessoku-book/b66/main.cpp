// #include <iostream>
#include <bits/stdc++.h>
#include <atcoder/all>
using namespace std;
using namespace atcoder;

using ll = long long;
using vi = vector<int>;
using vll = vector<ll>;
using pii = pair<int, int>;
using pll = pair<ll, ll>;

int main()
{
    int n, m;
    cin >> n >> m;
    vector<pair<int, int>> abs(m);
    for (int i = 0; i < m; i++)
    {
        int a, b;
        cin >> a >> b;
        a--; b--;
        abs.at(i).first = a;
        abs.at(i).second = b;
    }
    vector<pair<int, int>> ab_tmps(m);
    ab_tmps = abs;

    int q;
    cin >> q;
    vector<vector<int>> queries(q);
    for (int i = 0; i < q; i++)
    {
        int query;
        cin >> query;

        if (query == 1)
        {
            int x;
            cin >> x;
            x--;
            abs.at(x).first = -1;
            abs.at(x).second = -1;

            queries.at(i).push_back(query);
            queries.at(i).push_back(x);
        }
        else
        {
            int u, v;
            cin >> u >> v;
            u--;
            v--;
            queries.at(i).push_back(query);
            queries.at(i).push_back(u);
            queries.at(i).push_back(v);
        }
    }

    dsu d(n);
    for (pair<int, int> ab_values : abs)
    {
        int a, b;
        tie(a, b) = ab_values;
        if (a != -1)
        {
            d.merge(a, b);
        }
    }

    // 逆からのクエリ
    vector<string> ans;
    for (int i = q - 1; i >= 0; i--) {
        int query = queries.at(i)[0];

        if (query == 1)
        {
            int x = queries.at(i)[1];
            int a, b;
            tie(a, b) = ab_tmps[x];
            d.merge(a, b);
            // 処理
        } else {
            int u = queries.at(i)[1];
            int v = queries.at(i)[2];
            if (d.same(u, v)) {
                ans.push_back("Yes");
            } else {
                ans.push_back("No");
            }
        }
    }

    for (int i = ans.size() - 1; i >= 0; i--) {
        cout << ans[i] << endl;
    }

}
