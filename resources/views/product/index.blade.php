@extends('layouts.app')

@section('title','Product Cards')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@600;800&display=swap');
        
        :root {
            --primary-dark: #0a0e27;
            --primary-blue: #2d5af0;
            --accent-cyan: #00f5ff;
            --accent-purple: #b942ff;
            --accent-gold: #ffd700;
            --bg-gradient: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            --card-bg: rgba(255, 255, 255, 0.03);
            --border-glow: rgba(0, 245, 255, 0.3);
        }
        
        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            font-family: 'Space Mono', monospace;
        }
        
        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(45, 90, 240, 0.1) 0%, transparent 70%);
            top: -300px;
            right: -300px;
            border-radius: 50%;
            animation: pulse 12s ease-in-out infinite;
            z-index: 0;
        }
        
        body::after {
            content: '';
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(185, 66, 255, 0.08) 0%, transparent 70%);
            bottom: -200px;
            left: -200px;
            border-radius: 50%;
            animation: pulse 15s ease-in-out infinite reverse;
            z-index: 0;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.4; }
            50% { transform: scale(1.3) rotate(10deg); opacity: 0.7; }
        }
        
        /* Grid overlay */
        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(0, 245, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 245, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: 0;
        }
        
        .container {
            position: relative;
            z-index: 1;
        }
        
        .page-header {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.5),
                0 0 80px rgba(45, 90, 240, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            animation: slideDown 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .page-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            color: #ffffff;
            margin: 0;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 10px rgba(0, 245, 255, 0.3);
            background: linear-gradient(135deg, #ffffff 0%, var(--accent-cyan) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-add {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-purple)) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: #ffffff !important;
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(45, 90, 240, 0.4);
        }
        
        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0, 245, 255, 0.5);
        }
        
        .btn-add:hover::before {
            left: 100%;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .product-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            animation: cardEnter 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) both;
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
        
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.15s; }
        .product-card:nth-child(3) { animation-delay: 0.2s; }
        .product-card:nth-child(4) { animation-delay: 0.25s; }
        .product-card:nth-child(5) { animation-delay: 0.3s; }
        .product-card:nth-child(6) { animation-delay: 0.35s; }
        .product-card:nth-child(7) { animation-delay: 0.4s; }
        .product-card:nth-child(8) { animation-delay: 0.45s; }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                var(--accent-cyan) 50%, 
                transparent 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            border-color: rgba(0, 245, 255, 0.4);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(0, 245, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }
        
        .product-card:hover::before {
            opacity: 1;
        }
        
        .card-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.25rem;
        }
        
        .product-id {
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--accent-cyan);
            background: rgba(0, 245, 255, 0.1);
            padding: 0.4rem 0.85rem;
            border-radius: 20px;
            border: 1px solid rgba(0, 245, 255, 0.3);
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(0, 245, 255, 0.5);
        }
        
        .stock-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.4rem 0.85rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .stock-badge.in-stock {
            color: var(--accent-cyan);
            background: rgba(0, 245, 255, 0.1);
            border: 1px solid rgba(0, 245, 255, 0.3);
        }
        
        .stock-badge.low-stock {
            color: var(--accent-gold);
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .stock-badge.out-stock {
            color: #ff3864;
            background: rgba(255, 56, 100, 0.1);
            border: 1px solid rgba(255, 56, 100, 0.3);
        }
        
        .stock-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            animation: blink 2s ease-in-out infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        .product-name {
            /* font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1.25rem;
            line-height: 1.2;
            letter-spacing: -0.01em; */
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: #ffffff;
            margin-bottom: 1.25rem ;
            line-height: 1.2;
            letter-spacing: -0.01em;
            text-shadow: 0 2px 10px rgba(0, 245, 255, 0.3);
            background: linear-gradient(135deg, #ffffff 0%, var(--accent-cyan) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .price-section {
            background: rgba(45, 90, 240, 0.15);
            backdrop-filter: blur(10px);
            padding: 1.25rem;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(45, 90, 240, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .price-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--accent-gold);
            box-shadow: 0 0 15px var(--accent-gold);
        }
        
        .price-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .price-value {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent-gold);
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
        }
        
        .info-item {
            background: rgba(255, 255, 255, 0.03);
            padding: 0.875rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(0, 245, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .info-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 0.4rem;
            font-weight: 600;
        }
        
        .info-value {
            font-family: 'Syne', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }
        
        .timestamps {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }
        
        .timestamp-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.7rem;
        }
        
        .timestamp-label {
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .timestamp-label::before {
            content: '';
            width: 4px;
            height: 4px;
            background: var(--accent-cyan);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--accent-cyan);
        }
        
        .timestamp-value {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .card-actions {
            display: flex;
            gap: 0.625rem;
        }
        
        .btn-action {
            flex: 1;
            font-size: 0.75rem;
            padding: 0.625rem;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn-action i {
            margin-right: 0.25rem;
        }
        
        .btn-view {
            background: linear-gradient(135deg, #17a2b8, #0dcaf0);
            color: white;
            box-shadow: 0 4px 12px rgba(13, 202, 240, 0.3);
        }
        
        .btn-view:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(13, 202, 240, 0.5);
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ffc107, #ffca2c);
            color: #000;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
        }
        
        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.5);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .btn-delete:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.5);
        }
        
        .btn-action:active {
            transform: translateY(0);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 1.75rem;
            }
            
            .btn-add {
                font-size: 0.75rem;
                padding: 0.625rem 1.25rem;
            }
        }
        
        @media (max-width: 480px) {
            .card-actions {
                flex-direction: column;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--accent-cyan), var(--accent-purple));
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--accent-purple), var(--accent-cyan));
        }
    </style>
</head>

<body>
    <div class="grid-overlay"></div>
    
    <div class="container mt-5">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h1>Product Catalog</h1>
            <a href="{{ route('product.create') }}">
                <button class="btn-add">
                    <i class="bi bi-plus-circle"></i> Add Product
                </button>
            </a>
        </div>
        
        <div class="products-grid">
            @foreach ($products as $product)
                <div class="product-card">
                    <div class="card-header-row">
                        <div class="product-id">ID: {{ $product->id }}</div>
                        <div class="stock-badge {{ $product->stock > 50 ? 'in-stock' : ($product->stock > 0 ? 'low-stock' : 'out-stock') }}">
                            <div class="stock-dot"></div>
                            {{ $product->stock > 50 ? 'In Stock' : ($product->stock > 0 ? 'Low Stock' : 'Out of Stock') }}
                        </div>
                    </div>
                    
                    <h3 class="product-name">{{ $product->pro_name }}</h3>
                    
                    <div class="price-section">
                        <div class="price-label">Price</div>
                        <div class="price-value">${{ number_format($product->price, 2) }}</div>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Quantity</div>
                            <div class="info-value">{{ $product->qty }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Stock</div>
                            <div class="info-value">{{ $product->stock }}</div>
                        </div>
                    </div>
                    
                    <div class="timestamps">
                        <div class="timestamp-row">
                            <span class="timestamp-label">Created</span>
                            <span class="timestamp-value">{{ \Carbon\Carbon::parse($product->create_at)->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="timestamp-row">
                            <span class="timestamp-label">Updated</span>
                            <span class="timestamp-value">{{ \Carbon\Carbon::parse($product->updated_at)->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="{{ route('product.view', $product->id) }}">
                            <button class="btn-action btn-view" title="View">
                                <i class="bi bi-eye"></i> View
                            </button>
                         </a>
                        <a href="{{ route('product.edit', $product->id) }}">
                            <button class="btn-action btn-edit" title="Edit">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                        </a>
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-action btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>

</html>
@endsection