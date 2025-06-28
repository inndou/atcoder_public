import pyauto
from keyhac import *

def focus_open_window_by_title(window_title):
    wnd = pyauto.Window.find(None, window_title)
    if not wnd:
        print(f"window title{window_title} is not found.")
        return
    if wnd.isMinimized():
        wnd.restore()
    wnd.setForeground()
    wnd.setActive()

def close_window_by_title(window_title):
    wnd = pyauto.Window.find(None, window_title)
    if not wnd:
        print(f"window title{window_title} is not found.")
        return
    if wnd.isMinimized():
        wnd.restore()
    wnd.sendMessage(WM_CLOSE, 0, 0)
    # あるいは非同期に送りたい場合は postMessage:
    # wnd.postMessage(WM_CLOSE, 0, 0)

def dump_all_window_titles():
    print("=== Window Titles ===")
    titles = []
    def enum_cb(wnd, _):
        titles.append(wnd.getText())
        return True  # 列挙を続ける
    pyauto.Window.enum(enum_cb, None)
    for title in titles:
        print(title)
    print("=====================")

def configure(keymap):
    # ホットキー定義
    hotkeys = {
        "C-H": "Back",
        "C-M": "Enter",
        # "C-U": ["Esc", "d", "d", "i"],
    }

    # ホットキーを適用したいアプリのプロセス名リスト
    apps = [
        "JupyterLab.exe",
        "chrome.exe",
        "ChatGPT.exe",
        "LINE.exe",      # LINE デスクトップ
        "Slack.exe",     # Slack
        "Discord.exe",   # Discord
        "Habitica.exe",           # Habitica デスクトップ版 :contentReference[oaicite:2]{index=2}
        "HxCalendarAppImm.exe",
        "Anki.exe",
    ]

    # 各アプリごとにキーマップを作成してホットキーを設定
    for app in apps:
        keymap_app = keymap.defineWindowKeymap(app)
        for k, v in hotkeys.items():
            keymap_app[k] = v


    keymap_global = keymap.defineWindowKeymap()
    # Ctrl+Alt+Shift+1 → Webdis Monitor
    keymap_global["C-A-S-1"] = lambda: focus_open_window_by_title(
        "Webdis Monitor - Google Chrome")

    # Ctrl+Alt+Shift+2 → ウォッチベル
    keymap_global["C-A-S-2"] = lambda: focus_open_window_by_title(
        "商品 | アマゾンデータ可視化ツール | ウォッチベル - Google Chrome")

    # Ctrl+Alt+Shift+0 → タイトル一覧ダンプ
    keymap_global["C-A-S-0"] = dump_all_window_titles

    # Ctrl+Alt+Shift+9 → globalip.meを閉じる
    keymap_global["C-A-S-9"] = lambda: close_window_by_title(
        "What is my IP address? - Google Chrome"
    )
