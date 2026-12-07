
@extends('layouts.customer')

@section('title', 'Danh sách laptop')

@push('styles')
<style>
    .page-heading {
        margin-bottom: 28px;
    }

    .page-heading h1 {
        font-size: 30px;
        margin-bottom: 10px;
        color: #0f172a;
    }

    .page-heading p {
        color: #64748b;
        line-height: 1.6;
    }

    .filter-box {
        background: #ffffff;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1fr 250px auto auto;
        gap: 12px;
    }

    .filter-form input,
    .filter-form select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background: #ffffff;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #2563eb;
    }

    .btn {
        padding: 12px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-heading h2 {
        font-size: 21px;
    }

    .product-count {
        color: #64748b;
        font-size: 14px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .product-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.07);
    }

    .product-image {
        width: 100%;
        height: 210px;
        object-fit: contain;
        padding: 15px;
        background: #ffffff;
    }

    .product-info {
        padding: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .product-category {
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .product-name {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 12px;
        min-height: 40px;
        line-height: 1.4;
    }

    .product-price {
        color: #1d4ed8;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .product-stock {
        font-size: 13px;
        color: #64748b;
    }

    .empty-state {
        background: white;
        padding: 50px 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        text-align: center;
        color: #64748b;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 35px;
    }

    .pagination a,
    .pagination span {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: white;
        font-size: 14px;
    }

    .pagination a:hover {
        color: #2563eb;
        border-color: #2563eb;
    }

    .pagination .active {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    .pagination .disabled {
        color: #94a3b8;
        background: #f8fafc;
    }
    .detail-button {
    display: block;
    margin-top: 14px;
    padding: 10px;
    text-align: center;
    color: #fff;
    background: #2563eb;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.2s;
    }

.detail-button:hover {
    background: #1d4ed8;
}

    @media (max-width: 900px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 550px) {
        .product-grid {
            grid-template-columns: 1fr;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .page-heading h1 {
            font-size: 24px;
        }

        .section-heading {
            align-items: flex-start;
            gap: 8px;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="container">

    <div class="page-heading">
        <h1>Khám phá laptop</h1>
        <p>
            Tìm kiếm chiếc laptop phù hợp với nhu cầu học tập,
            làm việc và giải trí của bạn.
        </p>
    </div>

    {{-- Tìm kiếm và lọc danh mục --}}
    <div class="filter-box">
        <form action="{{ route('home') }}" method="GET" class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Tìm kiếm tên laptop..."
                value="{{ request('search') }}"
            >

            <select name="category_id">
                <option value="">Tất cả danh mục</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="{{ route('home') }}" class="btn btn-reset">
                Làm mới
            </a>

        </form>
    </div>

    {{-- Danh sách sản phẩm --}}
    <div class="section-heading">
        <h2>Sản phẩm mới nhất</h2>

        <span class="product-count">
            {{ $products->total() }} sản phẩm
        </span>
    </div>

    @if ($products->count() > 0)

        <div class="product-grid">

            @foreach ($products as $product)

                <div class="product-card">

                    <img
                        src="{{ $product->image }}"
                        alt="{{ $product->name }}"
                        class="product-image"
                        loading="lazy"
                    >

                    <div class="product-info">

                        <div class="product-category">
                            {{ $product->category->name ?? 'Chưa phân loại' }}
                        </div>

                        <h3 class="product-name">
                            {{ $product->name }}
                        </h3>

                        <div class="product-price">
                            {{ number_format($product->price, 0, ',', '.') }} VNĐ
                        </div>

                        <div class="product-stock">
                            @if ($product->stock > 0)
                                Còn {{ $product->stock }} sản phẩm
                            @else
                                Hết hàng
                            @endif
                        </div>

                    </div>
                    <a href="{{ route('customer.products.show', $product->id) }}"
                    class="detail-button">
                        Xem chi tiết
                    </a>

                </div>

            @endforeach

        </div>

        {{-- Phân trang --}}
        <div class="pagination">

            @if ($products->onFirstPage())
                <span class="disabled">Trước</span>
            @else
                <a href="{{ $products->previousPageUrl() }}">Trước</a>
            @endif

            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                @if ($page == $products->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}">Sau</a>
            @else
                <span class="disabled">Sau</span>
            @endif

        </div>

    @else

        <div class="empty-state">
            <h3>Không tìm thấy sản phẩm</h3>
            <p>Hãy thử từ khóa hoặc danh mục khác.</p>
        </div>

    @endif

</div>

@endsection
