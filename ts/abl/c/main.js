var __classPrivateFieldSet = (this && this.__classPrivateFieldSet) || function (receiver, state, value, kind, f) {
    if (kind === "m") throw new TypeError("Private method is not writable");
    if (kind === "a" && !f) throw new TypeError("Private accessor was defined without a setter");
    if (typeof state === "function" ? receiver !== state || !f : !state.has(receiver)) throw new TypeError("Cannot write private member to an object whose class did not declare it");
    return (kind === "a" ? f.call(receiver, value) : f ? f.value = value : state.set(receiver, value)), value;
};
var __classPrivateFieldGet = (this && this.__classPrivateFieldGet) || function (receiver, state, kind, f) {
    if (kind === "a" && !f) throw new TypeError("Private accessor was defined without a getter");
    if (typeof state === "function" ? receiver !== state || !f : !state.has(receiver)) throw new TypeError("Cannot read private member from an object whose class did not declare it");
    return kind === "m" ? f : kind === "a" ? f.call(receiver) : f ? f.value : state.get(receiver);
};
var _UnionFind__nodeRootNodes, _UnionFind__rootNodeSizes;
var mainAlbc = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].trim().split(" ").map(function (x) { return parseInt(x); }), n = _a[0], m = _a[1];
    var graphs = [];
    for (var i = 0; i < m; i++) {
        var _b = stdins[i + 1].trim().split(" ").map(function (x) { return parseInt(x); }), a = _b[0], b = _b[1];
        graphs.push([a - 1, b - 1]);
    }
    // console.log(graphs);
    var unionFind = new UnionFind(n);
    for (var _i = 0, graphs_1 = graphs; _i < graphs_1.length; _i++) {
        var graph_values = graphs_1[_i];
        var a = graph_values[0], b = graph_values[1];
        unionFind.unite(a, b);
    }
    var rootNodeSizes = unionFind.rootNodeSizes;
    // console.log(rootNodeSizes);
    var nodeRootNodes = unionFind.nodeRootNodes;
    // console.log(nodeRootNodes);
    var ans = new Set(rootNodeSizes);
    console.log(ans.size - 1);
};
var UnionFind = /** @class */ (function () {
    function UnionFind(n) {
        _UnionFind__nodeRootNodes.set(this, void 0);
        _UnionFind__rootNodeSizes.set(this, void 0);
        __classPrivateFieldSet(this, _UnionFind__nodeRootNodes, Array(n).fill(-1), "f");
        __classPrivateFieldSet(this, _UnionFind__rootNodeSizes, Array(n).fill(1), "f");
    }
    UnionFind.prototype.find = function (node) {
        if (__classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f")[node] === -1) {
            return node;
        }
        else {
            var nodes = [];
            while (__classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f")[node] >= 0) {
                nodes.push(node);
                node = __classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f")[node];
            }
            for (var _i = 0, nodes_1 = nodes; _i < nodes_1.length; _i++) {
                var nodeTmp = nodes_1[_i];
                __classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f")[nodeTmp] = node;
            }
            return node;
        }
    };
    UnionFind.prototype.unite = function (nodeA, nodeB) {
        var _a;
        var nodeARoot = this.find(nodeA);
        var nodeBRoot = this.find(nodeB);
        if (nodeARoot === nodeBRoot) {
            return false;
        }
        if (__classPrivateFieldGet(this, _UnionFind__rootNodeSizes, "f")[nodeA] > __classPrivateFieldGet(this, _UnionFind__rootNodeSizes, "f")[nodeB]) {
            _a = [nodeB, nodeA], nodeA = _a[0], nodeB = _a[1];
        }
        // nodeAのサイズが必ず小さい
        __classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f")[nodeB] = nodeA;
        __classPrivateFieldGet(this, _UnionFind__rootNodeSizes, "f")[nodeA] += __classPrivateFieldGet(this, _UnionFind__rootNodeSizes, "f")[nodeB];
        return true;
    };
    Object.defineProperty(UnionFind.prototype, "rootNodeSizes", {
        get: function () {
            return __classPrivateFieldGet(this, _UnionFind__rootNodeSizes, "f");
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(UnionFind.prototype, "nodeRootNodes", {
        get: function () {
            return __classPrivateFieldGet(this, _UnionFind__nodeRootNodes, "f");
        },
        enumerable: false,
        configurable: true
    });
    return UnionFind;
}());
_UnionFind__nodeRootNodes = new WeakMap(), _UnionFind__rootNodeSizes = new WeakMap();
mainAlbc();
//# sourceMappingURL=main.js.map