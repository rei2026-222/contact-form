<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ内容確認</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Meiryo", sans-serif;
            color: #4a3f35;
            background-color: #ffffff;
            margin: 0;
            padding: 40px 16px;
        }
        .confirm-container {
            max-width: 820px;
            margin: 0 auto;
        }
        .confirm-title {
            text-align: center;
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 32px;
            color: #5c4e42;
        }
        .confirm-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 36px;
        }
        .confirm-table th,
        .confirm-table td {
            border: 1px solid #e0dbd6;
            padding: 16px 20px;
            text-align: left;
            font-size: 14px;
            vertical-align: top;
        }
        .confirm-table th {
            width: 240px;
            background-color: #8b7969;
            color: #ffffff;
            font-weight: 500;
        }
        .confirm-table td {
            background-color: #ffffff;
            color: #4a3f35;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 24px;
        }
        .btn-send {
            background-color: #4a3f35;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            padding: 10px 40px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn-back {
            background-color: transparent;
            color: #5c4e42;
            border: none;
            text-decoration: underline;
            padding: 10px 20px;
            font-size: 15px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="confirm-container">
        <h1 class="confirm-title">Confirm</h1>

        <form action="{{ route('contacts.store') }}" method="post">
            @csrf

            <input type="hidden" name="category_id" value="{{ $contact['category_id'] }}">
            <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}">
            <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}">
            <input type="hidden" name="gender" value="{{ $contact['gender'] }}">
            <input type="hidden" name="email" value="{{ $contact['email'] }}">
            <input type="hidden" name="postcode" value="{{ $contact['postcode'] }}">
            <input type="hidden" name="address" value="{{ $contact['address'] }}">
            <input type="hidden" name="building" value="{{ $contact['building'] ?? '' }}">
            <input type="hidden" name="detail" value="{{ $contact['detail'] }}">

            <table class="confirm-table">
                <tr>
                    <th>お名前</th>
                    <td>{{ $contact['last_name'] }} {{ $contact['first_name'] }}</td>
                </tr>
                <tr>
                    <th>性別</th>
                    <td>
                        @if ((string) $contact['gender'] === '1')
                            男性
                        @elseif ((string) $contact['gender'] === '2')
                            女性
                        @else
                            その他
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td>{{ $contact['email'] }}</td>
                </tr>
                <tr>
                    <th>郵便番号</th>
                    <td>{{ $contact['postcode'] }}</td>
                </tr>
                <tr>
                    <th>住所</th>
                    <td>{{ $contact['address'] }}</td>
                </tr>
                <tr>
                    <th>建物名</th>
                    <td>{{ $contact['building'] ?? '' }}</td>
                </tr>
                <tr>
                    <th>お問い合わせの種類</th>
                    <td>{{ $category->content }}</td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td>{{ $contact['detail'] }}</td>
                </tr>
            </table>

            <div class="btn-group">
                <button type="submit" name="action" value="submit" class="btn-send">送信</button>
                <button type="submit" name="action" value="back" class="btn-back">修正</button>
            </div>
        </form>
    </div>
</body>
</html>