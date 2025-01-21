#include <iostream>
#include <vector>


struct UnionFind
{
private:
    std::vector<int> _root_node_sizes;
    std::vector<int> _node_root_nodes;


public:
    explicit UnionFind(int n)
    {
        this->_root_node_sizes.assign(n, 1);
        this->_node_root_nodes.assign(n, -1);
    }


    int find(int x)
    {
        if(this->_node_root_nodes[x] == -1)
        {
            return x;
        }

        int node = x;
        std::vector<int> nodes;
        while (this->_node_root_nodes[node] != -1)
        {
            nodes.push_back(node);
            node = this->_node_root_nodes[node];
        }

        return node;
    }


    bool unite(int x, int y)
    {
        int root_x = this->find(x);
        int root_y = this->find(y);

        if(root_x == root_y)
        {
            return false;
        }

        if(this->_root_node_sizes[root_x] < this->_root_node_sizes[root_y])
        {
            std::swap(root_x, root_y);
        }

        // root_yが小さい
        this->_node_root_nodes[root_y] = root_x;
        this->_root_node_sizes[root_x] += this->_root_node_sizes[root_y];

        return true;
    }

    bool isUnited(int x, int y)
    {
        if(this->find(x) == this->find(y))
        {
            return true;
        }
        return false;
    }
};


int main()
{
    int n, q;
    std::cin >> n >> q;

    UnionFind union_find(n);
    for(int i = 0; i < q; i++)
    {
        int query;
        std::cin >> query;
        int u, v;

        if(query == 1)
        {
            std::cin >> u >> v;
            union_find.unite(u - 1, v - 1);

        } else if(query == 2)
        {
            std::cin >> u >> v;
            if(union_find.isUnited(u - 1, v - 1) == true)
            {
                std::cout << "Yes" << std::endl;

            } else
            {
                std::cout << "No" << std::endl;
            }

        }
    }
}











// struct  UnionFind
// {
// private:
//     int _n;
//     std::vector<int> _root_node_sizes;
//     std::vector<int> _node_root_nodes;
//
// public:
//     explicit UnionFind(int n)
//     {
//         _n = n;
//         _node_root_nodes.assign(n, -1);
//         _root_node_sizes.assign(n, 1);
//     }
//
//
//     int find(int x)
//     {
//         if(_node_root_nodes[x] == -1)
//         {
//             return x;
//         }
//
//         std::vector<int> nodes;
//         int node = x;
//         while (_node_root_nodes[node] != -1)
//         {
//             nodes.push_back(node);
//             node = _node_root_nodes[node];
//         }
//
//         for(int i: nodes)
//         {
//             _node_root_nodes[i] = node;
//         }
//         return node;
//     }
//
//     bool unite(int x, int y)
//     {
//         int x_root = find(x);
//         int y_root = find(y);
//
//         if(x_root == y_root)
//         {
//             return true;
//         }
//
//         if (_root_node_sizes[x_root] < _root_node_sizes[y_root])
//         {
//             std::swap(x_root, y_root);
//         }
//
//         // yが小さい
//         _node_root_nodes[y_root] = x_root;
//         _root_node_sizes[x_root] += _root_node_sizes[y_root];
//         return false;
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
//     int n, q;
//     std::cin >> n >> q;
//
//     UnionFind union_find = UnionFind(n);
//     for(int i = 0; i < q; i++)
//     {
//         int query;
//         std::cin >> query;
//
//         if(query == 1)
//         {
//             int u, v;
//             std::cin >> u >> v;
//             union_find.unite(u - 1, v - 1);
//         } else
//         {
//             int u, v;
//             std::cin >> u >> v;
//             if(union_find.isUnited(u - 1, v - 1) == true)
//             {
//                 std::cout << "Yes" << std::endl;
//             } else
//             {
//                 std::cout << "No" << std::endl;
//             }
//         }
//     }
// }
