#include <iostream>
#include <vector>

int dfs(int x, std::vector<std::vector<int>> &trees, std::vector<int> &anss)
{
    int brunch_sum = 1;
    // 再帰完了条件
    if(trees[x].empty() == true)
    {
        return brunch_sum;
    }

    for(int brunch : trees[x])
    {
        if(x == 0 && brunch == 0)
        {
            continue;
        }

        brunch_sum += dfs(brunch, trees, anss);
    }

    anss[x] = brunch_sum - 1; // 自分の数は除外
    return brunch_sum;
}

int main()
{
    int n;
    std::cin >> n;
    std::vector<std::vector<int>> trees(n);

    for(int i = 1; i < n; i++)
    {
        int a;
        std::cin >> a;
        trees[a - 1].push_back(i);
    }

    std::vector<int> anss(n);
    int ans = dfs(0, trees, anss);

    int count = 0;
    for(int ans: anss)
    {
        std::cout << ans;
        count++;
        if(count != n)
        {
            std::cout << ' ';
        }
    }
    std::cout << std::endl;
}


