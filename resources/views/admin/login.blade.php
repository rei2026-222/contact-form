<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理者ログイン</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Meiryo", sans-serif;
            color: #4a3f35;
            background-color: #f7f4f1;
            margin: 0;
            padding: 60px 16px;
        }
        .login-card {
            max-width: 440px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5dfd9;
            border-radius: 4px;
            padding: 36px 32px;
        }
        .login-title {
            text-align: center;
            font-size: 24px;
            font-weight: 500;
            margin: 0 0 28px;
            color: #5c4e42;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #5c4e42;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background-color: #f4f4f4;
            border: 1px solid #e0dbd6;
            border-radius: 2px;
            padding: 10px 12px;
            font-size: 14px;
            color: #4a3f35;
        }
        .error-text {
            color: #d9534f;
            font-size: 13px;
            margin-top: 6px;
        }
        .btn-login {
            width: 100%;
            background-color: #4a3f35;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            padding: 11px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #8b7969;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1 class="login-title">管理者ログイン</h1>

        <form action="{{ route('login.submit') }}" method="post">
            @csrf

            <div class="form-group">
                <label for="email">メールアドレス</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">パスワード</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">ログイン</button>
        </form>

        <a href="{{ route('contacts.index') }}" class="back-link">お問い合わせフォームへ戻る</a>
    </div>
</body>
</html>