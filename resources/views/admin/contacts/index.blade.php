<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ管理一覧</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Meiryo", sans-serif;
            color: #4a3f35;
            background-color: #ffffff;
            margin: 0;
            padding: 32px 20px;
        }
        .admin-container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5dfd9;
        }
        .admin-title {
            font-size: 24px;
            font-weight: 500;
            margin: 0;
            color: #5c4e42;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .user-name {
            font-size: 13px;
            color: #8b7969;
        }
        .btn-logout {
            background-color: #ffffff;
            color: #5c4e42;
            border: 1px solid #c9bfb6;
            border-radius: 2px;
            padding: 6px 14px;
            font-size: 13px;
            cursor: pointer;
        }
        .status-alert {
            background-color: #eef6ee;
            border: 1px solid #b7dfb7;
            color: #2d6a2d;
            padding: 10px 14px;
            border-radius: 2px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }
        .filter-form input[type="text"],
        .filter-form select {
            background-color: #f4f4f4;
            border: 1px solid #e0dbd6;
            border-radius: 2px;
            padding: 8px 12px;
            font-size: 14px;
            color: #4a3f35;
        }
        .filter-form input[type="text"] {
            min-width: 240px;
        }
        .btn-search {
            background-color: #8b7969;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            padding: 8px 20px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-reset {
            display: inline-flex;
            align-items: center;
            background-color: #e5dfd9;
            color: #4a3f35;
            text-decoration: none;
            border-radius: 2px;
            padding: 8px 16px;
            font-size: 14px;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table.contacts-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .contacts-table th,
        .contacts-table td {
            border-bottom: 1px solid #e5dfd9;
            padding: 12px 10px;
            text-align: left;
            vertical-align: top;
        }
        .contacts-table th {
            background-color: #8b7969;
            color: #ffffff;
            font-weight: 500;
            white-space: nowrap;
        }
        .detail-cell {
            max-width: 280px;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .btn-delete {
            background-color: #c95b5b;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            padding: 5px 12px;
            font-size: 12px;
            cursor: pointer;
        }
        .pagination-wrap {
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">お問い合わせ一覧</h1>
            <div class="header-actions">
                <span class="user-name">{{ auth()->user()->email }}</span>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="btn-logout">ログアウト</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="status-alert">{{ session('status') }}</div>
        @endif

        <form action="{{ route('admin.contacts.index') }}" method="get" class="filter-form">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="名前・メール・内容で検索">

            <select name="gender">
                <option value="all">性別（すべて）</option>
                <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
                <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
                <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
            </select>

            <select name="category_id">
                <option value="all">お問い合わせ種類（すべて）</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->content }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-search">検索</button>
            <a href="{{ route('admin.contacts.index') }}" class="btn-reset">リセット</a>
        </form>

        <div class="table-wrap">
            <table class="contacts-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>お名前</th>
                        <th>性別</th>
                        <th>メールアドレス</th>
                        <th>お問い合わせ種類</th>
                        <th>お問い合わせ内容</th>
                        <th>受信日時</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>
                            <td>{{ $genderLabels[$contact->gender] ?? '不明' }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->category->content ?? '' }}</td>
                            <td class="detail-cell">{{ $contact->detail }}</td>
                            <td>{{ $contact->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="post" onsubmit="return confirm('このお問い合わせを削除しますか？');">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn-delete">削除</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">該当するお問い合わせはありません。</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $contacts->links() }}
        </div>
    </div>
</body>
</html>