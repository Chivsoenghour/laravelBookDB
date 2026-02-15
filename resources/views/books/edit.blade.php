<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Orbitron', 'Rajdhani', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0a0e27;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(138, 43, 226, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(0, 150, 255, 0.1) 0%, transparent 50%);
            animation: drift 20s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes drift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-50px, -50px) rotate(180deg); }
        }

        .scroll-container {
            max-height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px 0;
        }

        .scroll-container::-webkit-scrollbar {
            width: 8px;
        }

        .scroll-container::-webkit-scrollbar-track {
            background: rgba(0, 255, 255, 0.1);
        }

        .scroll-container::-webkit-scrollbar-thumb {
            background: rgba(0, 255, 255, 0.5);
            border-radius: 4px;
        }

        .scroll-container::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 255, 255, 0.7);
        }

        .form-container {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 
                0 0 60px rgba(0, 255, 255, 0.2),
                inset 0 0 60px rgba(0, 255, 255, 0.05);
            padding: 50px 45px;
            width: 100%;
            max-width: 550px;
            position: relative;
            z-index: 1;
            margin: auto;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #00ffff, #8a2be2, #0096ff, #00ffff);
            border-radius: 20px;
            z-index: -1;
            opacity: 0.5;
            filter: blur(10px);
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.6; }
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .form-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
        }

        .form-header h1 {
            color: #00ffff;
            font-size: 32px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }

        .form-header p {
            color: #8b9dc3;
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        label {
            display: block;
            color: #00ffff;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 10px;
            font-size: 15px;
            background: rgba(10, 14, 39, 0.6);
            color: #ffffff;
            transition: all 0.3s ease;
            font-family: 'Courier New', monospace;
        }

        input[type="text"]::placeholder,
        input[type="number"]::placeholder {
            color: rgba(139, 157, 195, 0.5);
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #00ffff;
            background: rgba(0, 255, 255, 0.05);
            box-shadow: 
                0 0 20px rgba(0, 255, 255, 0.3),
                inset 0 0 20px rgba(0, 255, 255, 0.1);
        }

        input[type="file"] {
            width: 100%;
            padding: 14px;
            border: 2px dashed rgba(138, 43, 226, 0.5);
            border-radius: 10px;
            background: rgba(138, 43, 226, 0.1);
            color: #8b9dc3;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
        }

        input[type="file"]:hover {
            border-color: #8a2be2;
            background: rgba(138, 43, 226, 0.2);
            box-shadow: 0 0 20px rgba(138, 43, 226, 0.3);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 40px;
        }

        button {
            flex: 1;
            padding: 16px 28px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        button:hover::before {
            width: 300px;
            height: 300px;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #00ffff 0%, #0096ff 100%);
            color: #0a0e27;
            border: 2px solid #00ffff;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
        }

        button[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.5);
        }

        button[type="button"] {
            background: rgba(15, 23, 42, 0.8);
            color: #8b9dc3;
            border: 2px solid rgba(139, 157, 195, 0.3);
        }

        button[type="button"]:hover {
            background: rgba(30, 41, 59, 0.9);
            border-color: #8b9dc3;
            color: #ffffff;
        }

        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: scan 3s linear infinite;
            pointer-events: none;
        }

        @keyframes scan {
            0% { top: 0; opacity: 0; }
            50% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        .corner {
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid #00ffff;
        }

        .corner-tl { top: 10px; left: 10px; border-right: none; border-bottom: none; }
        .corner-tr { top: 10px; right: 10px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: 10px; left: 10px; border-right: none; border-top: none; }
        .corner-br { bottom: 10px; right: 10px; border-left: none; border-top: none; }

        @media (max-width: 600px) {
            .form-container {
                padding: 35px 25px;
            }
            
            .form-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="scroll-container">
        <div class="form-container">
            <div class="scan-line"></div>
            <div class="corner corner-tl"></div>
            <div class="corner corner-tr"></div>
            <div class="corner corner-bl"></div>
            <div class="corner corner-br"></div>

            <div class="form-header">
                <h1>⚡ Edit Book Data ⚡</h1>
                <p>Initialize Book Protocol</p>
            </div>

            <form action="{{ route('books.update',$book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="bookname">▸ Book Name</label>
                    <input type="text" name="bookname" id="bookname" value="{{ $book->bookname }}">
                </div>

                <div class="form-group">
                    <label for="booktitle">▸ Book Title</label>
                    <input type="text" name="booktitle" id="booktitle" value="{{ $book->booktitle }}">
                </div>

                <div class="form-group">
                    <label for="author">▸ Author</label>
                    <input type="text" name="author" id="author" value="{{ $book->author }}">
                </div>

                <div class="form-group">
                    <label for="price">▸ Price ($)</label>
                    <input type="number" name="price" id="price" value="{{ $book->price }}" step="0.01">
                </div>

                <div class="form-group">
                    <label for="stock">▸ Stock Quantity</label>
                    <input type="number" name="stock" id="stock" value="{{ $book->stock }}">
                </div>

                <div class="form-group">
                    <label for="image">▸ Upload Image</label>
                    <input type="file" name="image" id="image" class="@error('image') is-invalid @enderror" value="{{ $book->image }}" accept="image/*">
                </div>

                <div class="button-group">
                    <a href="{{ route('books.index') }}" style="flex: 1; text-decoration: none;">
                        <button type="button" style="width: 100%;">
                            <span style="position: relative; z-index: 1;">◀ CANCEL</span>
                        </button>
                    </a>
                    <button type="submit">
                        <span style="position: relative; z-index: 1;">Update ▶</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>