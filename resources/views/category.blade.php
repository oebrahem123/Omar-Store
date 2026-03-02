@extends('layouts.master')
@section('content')
    <style>
        .single-product-item {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            font-size: 13px;
        }


        .product-info {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-description {
            color: #555;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* عدد السطور */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.3s ease;
        }

        .product-description.expanded {
            -webkit-line-clamp: unset;
            max-height: none;
        }

        .read-more {
            cursor: pointer;
            font-size: 11px;
            color: #007bff;
            display: none;
            margin-top: 4px;
        }

        .product-price-section {
            margin-top: auto;
        }

        .product-price {
            font-size: 22px;
            font-weight: bold;

            color: #000;
        }

        .product-quantity-label {
            font-size: 15px;
            color: #777;
            margin-top: 10px;
        }

        .btn-success {
            background-color: null;
            border-color: #F28123;
        }

        .product-quantity-value {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            padding-bottom: 10px;
        }

        .product-actions {
            margin-top: 10px;
        }

        .cart-btn {
            width: 100%;
            margin-bottom: 6px;
            padding: 6px 10px;
            font-size: 13px;
        }

           .product-actions .btn {
            width: 48% !important ;
            padding: 10px 20px;
            font-size: 12px;
            border-color: #F28123;
        }
    </style>
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <!-- فلاتر التصنيفات -->
            <div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                            @foreach ($categories as $item)
                                <li data-filter="._{{ $item->id }}">{{ $item->name }}</li>
                            @endforeach
                            <li class="active" data-filter="*">الكل</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- المنتجات -->
            <div class="row product-lists">
                @foreach ($products as $item)
                    <div class="col-lg-4 col-md-6 text-center _{{ $item->category_id }}">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="/single-product/{{ $item->id }}">
                                    <img src="{{ asset($item->imagepath) }}"
                                        style="width:250px; height:250px; object-fit:cover; border-radius:8px;"
                                        alt="{{ $item->name }}">
                                </a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <div class="product-price-section mt-">
                                <div class="product-quantity-label">السعر</div>
                                <div class="product-price">{{ $item->price }} ج.م</div>

                                <div class="product-quantity-label">الكمية المتاحة</div>
                                <div class="product-quantity-value">{{ $item->quantity }}</div>
                            </div>
                            <a href="/addproducttocart/{{ $item->id }}" class="cart-btn btn btn-success btn-sm"
                                >
                                <i class="fas fa-shopping-cart"></i> إضافة إلى السلة
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            {{-- <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
   {{ $products->links('vendor.pagination.custom') }}

</div>

                </div>
            </div> --}}
        </div>
    </div>
@endsection
