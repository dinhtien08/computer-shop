@extends('layouts.customer')

@section('title', $product->name)

@push('styles')
<style>
    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: #fff;
        padding: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        margin-top: 24px;
    }

    .product-image {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 350px;
        background: #f8fafc;
        border-radius: 12px;
        padding: 24px;
    }

    .product-image img {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
    }

    .product-info {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .product-category {
        display: inline-block;
        width: fit-content;
        padding: 6px 12px;
        color: #2563eb;
        background: #eff6ff;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .product-name {
        color: #111827;
        font-size: 28px;
        font-weight: 700;
        line-height: 1.4;
    }

    .product-price {
        color: #2563eb;
        font-size: 28px;
        font-weight: 700;
    }

    .product-description {
        color: #4b5563;
        line-height: 1.8;
        white-space: pre-line;
    }

    .product-stock {
        padding: 14px;
        background: #f8fafc;
        border-radius: 8px;
        color: #374151;
    }

    .stock-available {
        color: #15803d;
        font-weight: 600;
    }

    .stock-unavailable {
        color: #dc2626;
        font-weight: 600;
    }

    .back-button {
        display: inline-block;
        margin-top: 24px;
        padding: 10px 18px;
        color: #2563eb;
        background: #fff;
        border: 1px solid #2563eb;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    .back-button:hover {
        color: #fff;
        background: #2563eb;
    }

    @media (max-width: 768px) {
        .product-detail {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 20px;
        }

        .product-image {
            min-height: 250px;
        }

        .product-name {
            font-size: 23px;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <a href="{{ route('home') }}" class="back-button">
        ← Quay lại danh sách sản phẩm
    </a>

    <div class="product-detail">
        <div class="product-image">
            @if ($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            @else
                <p>Chưa có hình ảnh sản phẩm</p>
            @endif
        </div>

        <div class="product-info">
            <span class="product-category">
                {{ $product->category->name ?? 'Chưa phân loại' }}
            </span>

            <h1 class="product-name">
                {{ $product->name }}
            </h1>

            <div class="product-price">
                {{ number_format($product->price, 0, ',', '.') }} VNĐ
            </div>

            <div class="product-stock">
                Tình trạng:
                @if ($product->stock > 0)
                    <span class="stock-available">
                        Còn hàng ({{ $product->stock }} sản phẩm)
                    </span>
                @else
                    <span class="stock-unavailable">
                        Hết hàng
                    </span>
                @endif
            </div>

            <div>
                <h3>Mô tả sản phẩm</h3>
                <p class="product-description">
                    {{ $product->description ?: 'Sản phẩm chưa có mô tả.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection