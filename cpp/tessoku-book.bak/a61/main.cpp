# include <iostream>
# include <vector>

int main()
{
    int n, m;
    std::cin >> n >> m;

    std::vector<std::vector<int>> maps(n);
    for(int i = 0; i < m; i++)
    {
        int a, b;
        std::cin >> a >> b;

        maps[a - 1].push_back(b - 1); // TODO
        maps[b - 1].push_back(a - 1); // TODO
    }

    for(int i = 0; i < n; i++)
    {
        std::cout << (i + 1) << ": {";
        for(int j = 0; j < maps.at(i).size(); j++)
        {
            std::cout << maps.at(i).at(j) + 1;
            if(j != maps.at(i).size() - 1)
            {
                std::cout << ", ";
            }
        }

        std::cout << "}" << std::endl;
    }
}
