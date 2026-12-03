<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Meiryo", sans-serif;
            color: #4a3f35;
            background-color: #ffffff;
            margin: 0;
            padding: 40px 16px;
        }
        .contact-container {
            max-width: 820px;
            margin: 0 auto;
        }
        .contact-title {
            text-align: center;
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 40px;
            color: #5c4e42;
        }
        .form-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 24px;
        }
        .form-label {
            width: 240px;
            padding-top: 10px;
            font-size: 15px;
            font-weight: 500;
            color: #5c4e42;
            flex-shrink: 0;
        }
        .required {
            color: #e06c6c;
            margin-left: 4px;
        }
        .form-control-area {
            flex: 1;
        }
        .name-inputs {
            display: flex;
            gap: 24px;
        }
        .name-inputs .input-group {
            flex: 1;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            background-color: #f4f4f4;
            border: 1px solid #e5e5e5;
            border-radius: 2px;
            padding: 10px 14px;
            font-size: 14px;
            color: #4a3f35;
        }
        textarea {
            height: 130px;
            resize: vertical;
        }
        .example-text {
            margin-top: 6px;
            font-size: 12px;
            color: #a0958b;
        }
        .error-text {
            margin-top: 6px;
            font-size: 13px;
            color: #d9534f;
        }
        .gender-group {
            display: flex;
            align-items: center;
            gap: 48px;
            padding-top: 10px;
        }
        .gender-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            cursor: pointer;
        }
        .postcode-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .postcode-mark {
            font-size: 15px;
            color: #5c4e42;
        }
        .submit-area {
            text-align: center;
            margin-top: 36px;
        }
        .btn-submit {
            background-color: #4a3f35;
            color: #ffffff;
            border: none;
            border-radius: 2px;
            padding: 10px 44px;
            font-size: 15px;
            cursor: pointer;
        }
        @media (max-width: 700px) {
            .form-row { flex-direction: column; }
            .form-label { width: 100%; padding-top: 0; margin-bottom: 8px; }
            .name-inputs { flex-direction: column; gap: 12px; }
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <h1 class="contact-title">お問い合わせ</h1>

        <form action="{{ route('contacts.confirm') }}" method="post">
            @csrf

            <div class="form-row">
                <label class="form-label">お名前<span class="required">※</span></label>
                <div class="form-control-area name-inputs">
                    <div class="input-group">
                        <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="例) 山田">
                        <div class="example-text">例) 山田</div>
                        @error('last_name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="input-group">
                        <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="例) 太郎">
                        <div class="example-text">例) 太郎</div>
                        @error('first_name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-row">
                <label class="form-label">性別<span class="required">※</span></label>
                <div class="form-control-area">
                    <div class="gender-group">
                        <label class="gender-label">
                            <input type="radio" name="gender" value="1" {{ old('gender', '1') == '1' ? 'checked' : '' }}>
                            <span>男性</span>
                        </label>
                        <label class="gender-label">
                            <input type="radio" name="gender" value="2" {{ old('gender') == '2' ? 'checked' : '' }}>
                            <span>女性</span>
                        </label>
                        <label class="gender-label">
                            <input type="radio" name="gender" value="3" {{ old('gender') == '3' ? 'checked' : '' }}>
                            <span>その他</span>
                        </label>
                    </div>
                    @error('gender')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="email" class="form-label">メールアドレス<span class="required">※</span></label>
                <div class="form-control-area">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="例) test@example.com">
                    <div class="example-text">例) test@example.com</div>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="postcode" class="form-label">郵便番号<span class="required">※</span></label>
                <div class="form-control-area">
                    <div class="postcode-wrapper">
                        <span class="postcode-mark">〒</span>
                        <input id="postcode" type="text" name="postcode" value="{{ old('postcode') }}" placeholder="例) 123-4567">
                    </div>
                    <div class="example-text">例) 123-4567</div>
                    @error('postcode')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="address" class="form-label">住所<span class="required">※</span></label>
                <div class="form-control-area">
                    <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="例) 東京都渋谷区千駄ヶ谷1-2-3">
                    <div class="example-text">例) 東京都渋谷区千駄ヶ谷1-2-3</div>
                    @error('address')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="building" class="form-label">建物名</label>
                <div class="form-control-area">
                    <input id="building" type="text" name="building" value="{{ old('building') }}" placeholder="例) 千駄ヶ谷マンション101">
                    <div class="example-text">例) 千駄ヶ谷マンション101</div>
                    @error('building')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="category_id" class="form-label">お問い合わせの種類<span class="required">※</span></label>
                <div class="form-control-area">
                    <select id="category_id" name="category_id">
                        <option value="">選択してください</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->content }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="detail" class="form-label">お問い合わせ内容<span class="required">※</span></label>
                <div class="form-control-area">
                    <textarea id="detail" name="detail" placeholder="お問い合わせ内容をご入力ください">{{ old('detail') }}</textarea>
                    @error('detail')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="submit-area">
                <button type="submit" class="btn-submit">確認画面</button>
            </div>
        </form>
    </div>
</body>
</html>