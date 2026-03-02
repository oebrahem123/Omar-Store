@extends('layouts.master')
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/product.css') }}">


    <div class="product-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">منتجاتنا</span></h3>
                        <p>مجموعة متنوعة من المنتجات المتاحة حاليًا</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($products as $item)
                    <div class="col-lg-4 col-md-6 text-center d-flex mb-4">
                        <div class="single-product-item flex-fill">
                              <a href="/single-product/{{ $item->id }}">
                            <div class="product-image"> <img src="{{ url($item->imagepath) }}"
                                    style="width:250px; height:250px; object-fit:cover; border-radius:8px;" alt="">
                            </div>
</a>
                            <div class="product-info mt-2">
                                <div class="product-name">{{ $item->name }}</div>

                                <div class="product-description" id="desc-{{ $item->id }}">
                                    {{ $item->description }}
                                </div>

                                {{-- زر "اعرف أكثر" --}}
                                <span class="read-more" id="read-more-{{ $item->id }}"
                                    onclick="toggleDescription({{ $item->id }})">
                                    اعرف أكثر <i class="fas fa-chevron-down small"></i>
                                </span>

                                {{-- السعر والكمية --}}
                                <div class="product-price-section mt-">
                                    <div class="product-quantity-label">السعر</div>
                                    <div class="product-price">{{ $item->price }} ج.م</div>

                                    <div class="product-quantity-label">الكمية المتاحة</div>
                                    <div class="product-quantity-value">{{ $item->quantity }}</div>
                                </div>
                            </div>

                            {{-- الأزرار --}}
                            <div class="product-actions mt-3">
                                <a href="/addproducttocart/{{ $item->id }}" class="cart-btn btn btn-success btn-sm"
                                    style="width: 100%">
                                    <i class="fas fa-shopping-cart"></i> إضافة إلى السلة
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Pagination -->

            <div class="row">
                <div class="col-lg-12 text-center" style="">
                    <div class="pagination-wrap">
                        {{ $products->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        </div>

    </div>



    {{-- JavaScript لزر "اعرف أكثر" --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const descriptions = document.querySelectorAll('.product-description');
            descriptions.forEach(desc => {
                if (desc.scrollHeight > desc.clientHeight + 10) {
                    const id = desc.id.split('-')[1];
                    const readMore = document.getElementById(`read-more-${id}`);
                    if (readMore) {
                        readMore.style.display = 'inline-block';
                    }
                }
            });
        });

        function toggleDescription(id) {
            const desc = document.getElementById(`desc-${id}`);
            const readMore = document.getElementById(`read-more-${id}`);

            if (desc.classList.contains('expanded')) {
                desc.classList.remove('expanded');
                readMore.innerHTML = 'اعرف أكثر <i class="fas fa-chevron-down small"></i>';
            } else {
                desc.classList.add('expanded');
                readMore.innerHTML = 'عرض أقل <i class="fas fa-chevron-up small"></i>';
            }
        }
    </script>
@endsection
