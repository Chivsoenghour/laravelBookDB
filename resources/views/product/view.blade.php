@extends('layouts.app')

@section('title','Product Detail')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Card Design</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0a0e27;
            --accent: #00f5d4;
            --accent-glow: #00d9ff;
            --surface: #1a1f3a;
            --surface-light: #252b4a;
            --text: #e0e6ff;
            --text-dim: #8892b8;
            --border: #2a3358;
            --warning: #ffd700;
            --danger: #ff3864;
            --success: #00ff88;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0, 245, 212, 0.15) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            animation: pulse 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 217, 255, 0.1) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
            animation: pulse 6s ease-in-out infinite reverse;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.2); opacity: 0.5; }
        }

        .card {
            background: var(--surface);
            border-radius: 24px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            position: relative;
            border: 1px solid var(--border);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(0, 245, 212, 0.1) inset;
            overflow: hidden;
            animation: cardEnter 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                var(--accent) 50%, 
                transparent 100%);
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            animation: slideDown 0.5s ease 0.2s both;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .id-badge {
            font-family: 'Orbitron', monospace;
            font-size: 11px;
            font-weight: 700;
            color: var(--accent);
            background: rgba(0, 245, 212, 0.1);
            padding: 6px 12px;
            border-radius: 20px;
            border: 1px solid rgba(0, 245, 212, 0.3);
            letter-spacing: 1.5px;
            text-shadow: 0 0 10px rgba(0, 245, 212, 0.5);
        }

        .stock-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            animation: fadeIn 0.5s ease 0.3s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .stock-indicator.in-stock {
            color: var(--success);
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .stock-indicator.low-stock {
            color: var(--warning);
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .stock-indicator.out-of-stock {
            color: var(--danger);
            background: rgba(255, 56, 100, 0.1);
            border: 1px solid rgba(255, 56, 100, 0.3);
        }

        .stock-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .product-name {
            font-family: 'Orbitron', monospace;
            font-size: 28px;
            font-weight: 900;
            color: var(--text);
            margin-bottom: 8px;
            line-height: 1.2;
            animation: slideRight 0.6s ease 0.3s both;
            background: linear-gradient(135deg, var(--text) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @keyframes slideRight {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .price-section {
            background: var(--surface-light);
            padding: 20px;
            border-radius: 16px;
            margin: 24px 0;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            animation: scaleIn 0.5s ease 0.4s both;
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .price-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--accent);
            box-shadow: 0 0 20px var(--accent);
        }

        .price-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-dim);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .price-value {
            font-family: 'Orbitron', monospace;
            font-size: 36px;
            font-weight: 900;
            color: var(--accent);
            text-shadow: 0 0 20px rgba(0, 245, 212, 0.4);
        }

        .quantity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
            animation: slideUp 0.5s ease 0.5s both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .quantity-item {
            background: var(--surface-light);
            padding: 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .quantity-item:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 245, 212, 0.15);
        }

        .quantity-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-dim);
            margin-bottom: 6px;
            font-weight: 600;
        }

        .quantity-value {
            font-family: 'Orbitron', monospace;
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
        }

        .timestamps {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            animation: fadeIn 0.5s ease 0.6s both;
        }

        .timestamp-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        .timestamp-label {
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timestamp-label::before {
            content: '';
            width: 4px;
            height: 4px;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--accent);
        }

        .timestamp-value {
            font-family: 'Orbitron', monospace;
            color: var(--text);
            font-weight: 400;
        }

        .corner-accent {
            position: absolute;
            width: 60px;
            height: 60px;
            bottom: 0;
            right: 0;
            background: linear-gradient(135deg, transparent 50%, var(--accent) 50%);
            opacity: 0.1;
            border-radius: 0 0 24px 0;
        }

        /* Back Button Styling */
        .btn-primary {
            margin-top: 24px;
            animation: fadeIn 0.5s ease 0.7s both;
        }

        .btn-primary a {
            text-decoration: none;
            display: block;
        }

        .btn-primary button {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            padding: 1rem 1.75rem;
            background: var(--surface-light);
            color: var(--accent);
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border: 2px solid var(--accent);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 20px rgba(0, 245, 212, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 245, 212, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary button::after {
            content: '\2190';
            font-family: 'Orbitron', monospace;
            font-size: 1.2rem;
            position: absolute;
            left: 1.5rem;
            transition: transform 0.3s ease;
        }

        .btn-primary button:hover {
            background: rgba(0, 245, 212, 0.1);
            box-shadow: 0 0 40px rgba(0, 245, 212, 0.6);
            transform: translateY(-3px);
            border-color: var(--accent-glow);
        }

        .btn-primary button:hover::before {
            left: 100%;
        }

        .btn-primary button:hover::after {
            transform: translateX(-3px);
        }

        .btn-primary button:active {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1 class="product-name">Product Detail</h1>
        <div class="card-header">
            <div class="id-badge">ID: {{ $product->id }}</div>
            <div class="stock-indicator in-stock">
                <div class="stock-dot"></div>
                IN STOCK
            </div>
        </div>

        <h1 class="product-name">{{ $product->pro_name }}</h1>

        <div class="price-section">
            <div class="price-label">Price</div>
            <div class="price-value">{{ $product->price }}</div>
        </div>

        <div class="quantity-grid">
            <div class="quantity-item">
                <div class="quantity-label">Quantity</div>
                <div class="quantity-value">{{ $product->qty }}</div>
            </div>
            <div class="quantity-item">
                <div class="quantity-label">Stock</div>
                <div class="quantity-value">{{ $product->stock}}</div>
            </div>
        </div>

        <div class="timestamps">
            <div class="timestamp-item">
                <span class="timestamp-label">Created_At</span>
                <span class="timestamp-value">{{ $product->created_at }}</span>
            </div>
            <div class="timestamp-item">
                <span class="timestamp-label">Updated_At</span>
                <span class="timestamp-value">{{ $product->updated_at }}</span>
            </div>
        </div>

        <div class="corner-accent"></div>
        <div class="btn btn-primary">
            <a href="{{ route('product.index') }}">
                <button type="button">
                    Back
                </button>
            </a>
        </div>
    </div>
</body>
</html>
@endsection