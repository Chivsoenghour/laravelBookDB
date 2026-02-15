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
            overflow-x: hidden;
        }

        body {
            font-family: 'Orbitron', 'Rajdhani', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0a0e27;
            padding: 40px 20px;
            position: relative;
            min-height: 100vh;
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
            z-index: 0;
        }

        @keyframes drift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-50px, -50px) rotate(180deg); }
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .row {
            display: flex;
            justify-content: center;
        }

        .col-12 {
            width: 100%;
        }

        .card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 
                0 0 60px rgba(0, 255, 255, 0.2),
                inset 0 0 60px rgba(0, 255, 255, 0.05);
            overflow: hidden;
            position: relative;
        }

        .card::before {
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

        .corner {
            position: absolute;
            width: 25px;
            height: 25px;
            border: 2px solid #00ffff;
            pointer-events: none;
            z-index: 10;
        }

        .corner-tl { top: 15px; left: 15px; border-right: none; border-bottom: none; }
        .corner-tr { top: 15px; right: 15px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: 15px; left: 15px; border-right: none; border-top: none; }
        .corner-br { bottom: 15px; right: 15px; border-left: none; border-top: none; }

        .scan-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: scan 4s linear infinite;
            pointer-events: none;
            z-index: 10;
        }

        @keyframes scan {
            0% { top: 0; opacity: 0; }
            50% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        .profile-header {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.2) 0%, rgba(138, 43, 226, 0.2) 100%);
            padding: 40px;
            text-align: center;
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
            position: relative;
        }

        .profile-image-container {
            display: inline-block;
            position: relative;
            margin-bottom: 20px;
        }

        .profile-image-container::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border: 2px solid rgba(0, 255, 255, 0.5);
            border-radius: 15px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.05); opacity: 1; }
        }

        .profile-image {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #00ffff;
            box-shadow: 
                0 0 30px rgba(0, 255, 255, 0.4),
                inset 0 0 30px rgba(0, 255, 255, 0.1);
        }

        .card-body {
            padding: 40px;
        }

        .info-item {
            margin-bottom: 28px;
            padding: 20px;
            background: rgba(0, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 255, 0.2);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            background: rgba(0, 255, 255, 0.1);
            border-color: rgba(0, 255, 255, 0.4);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .info-label {
            color: #00ffff;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label i {
            font-size: 16px;
        }

        .info-label::before {
            content: '▸';
            color: #00ffff;
            font-size: 14px;
        }

        .info-value {
            color: #ffffff;
            font-size: 16px;
            font-family: 'Courier New', monospace;
            padding-left: 22px;
        }

        .btn-back {
            width: 100%;
            padding: 16px 28px;
            background: linear-gradient(135deg, #00ffff 0%, #0096ff 100%);
            color: #0a0e27;
            border: 2px solid #00ffff;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }

        .btn-back::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-back:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.6);
        }

        .btn-back i {
            margin-right: 8px;
            font-size: 16px;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .page-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title h1 {
            color: #00ffff;
            font-size: 32px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .profile-header {
                padding: 30px 20px;
            }

            .profile-image {
                width: 180px;
                height: 180px;
            }

            .card-body {
                padding: 25px 20px;
            }

            .page-title h1 {
                font-size: 24px;
            }

            .info-value {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-title">
            <h1>⚡ BOOK DETAILS ⚡</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                
                <div class="card profile-card">
                    <div class="corner corner-tl"></div>
                    <div class="corner corner-tr"></div>
                    <div class="corner corner-bl"></div>
                    <div class="corner corner-br"></div>
                    <div class="scan-line"></div>
                    
                    <!-- Profile Header -->
                    <div class="profile-header">
                        <div class="profile-image-container">
                            <img src="{{ Storage::url($book->image) }}" 
                                alt="image Picture" 
                                class="profile-image">
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Name -->
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-person-fill"></i>Book Name
                            </div>
                            <div class="info-value">{{ $book->bookname }}</div>
                        </div>
                        
                        <!-- Gender -->
                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Book Title
                            </div>
                            <div class="info-value">{{ $book->booktitle }}</div>
                        </div>
                        
                        <!-- Address -->
                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Author
                            </div>
                            <div class="info-value">
                               {{ $book->author }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Price
                            </div>
                            <div class="info-value">
                               {{ $book->price }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Stock
                            </div>
                            <div class="info-value">
                               {{ $book->stock }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Create_At
                            </div>
                            <div class="info-value">
                               {{ $book->created_at }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i></i>Update_At
                            </div>
                            <div class="info-value">
                               {{ $book->updated_at }}
                            </div>
                        </div>
                        
                        <!-- Back Button -->
                        <div class="mt-4">
                            <button class="btn btn-primary btn-back" onclick="goBack()">
                                <i class="bi bi-arrow-left me-2"></i><span style="position: relative; z-index: 1;">◀ Back</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>