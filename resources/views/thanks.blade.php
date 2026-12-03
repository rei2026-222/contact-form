<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>送信完了</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Meiryo", sans-serif;
            color: #4a3f35;
            background-color: #ffffff;
            margin: 0;
            padding: 120px 16px;
            text-align: center;
        }
        .thanks-message {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 32px;
            color: #5c4e42;
        }
        .btn-home {
            display: inline-block;
            background-color: #4a3f35;
            color: #ffffff;
            text-decoration: none;
            border-radius: 2px;
            padding: 10px 36px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <p class="thanks-message">お問い合わせありがとうございました</p>
    <a href="{{ route('contacts.index') }}" class="btn-home">HOME</a>
</body>
</html>