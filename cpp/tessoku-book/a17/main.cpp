#include <iostream>
#include <limits>
#include <stack>
#include <queue>

int n;
int dists[n + 1];
std::string route_min;

int dfs(int n, int i, std::stack<int> routes, int as[n - 1], int bs[n - 2]) // TODO参照渡しでは?
{
    // 再帰完了条件
    if(i == n)
    {
        return 1;
    }

    routes.push(i);
    // 2
    dfs(n, i + 1, routes, as, bs);
    dists[i] = std::min(dists[i], dists[i - 1] + as[i - 1]);

    // 3
    if(i >= 2)
    {
        dists[i] = std::min(dists[i], dists[i - 2] + bs[i - 2]);
    }
    routes.pop();


}


int main()
{
    std::cin >> n;

    int as[n - 1];
    for(int i = 0; i < n - 1; i++)
    {
        std::cin >> as[i];
    }
    int bs[n - 2];
    for(int i = 0; i < n - 2; i++)
    {
        std::cin >> bs[i];
    }

    for(int i = 0; i <= n; i++)
    {
        dists[i] = std::numeric_limits<int>::max();
    }
    dists[0] = 0;


    for(int i = 1; i < n; i++)
    {
        // 2
        dists[i] = std::min(dists[i], dists[i - 1] + as[i - 1]);

        // 3
        if(i >= 2)
        {
            dists[i] = std::min(dists[i], dists[i - 2] + bs[i - 2]);
        }
    }

    std::cout << dists[n - 1] << std::endl;
}





