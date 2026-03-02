@extends('layouts.master')
@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/product.css') }}">

  <style>
    body.modal-open {
  overflow-y: scroll !important;
  padding-right: 0 !important;
}
    .custom-close-btn {
    background: transparent;
    border: none;
    font-size: 1.5rem;
    color: #2c3e50;
    cursor: pointer;
    transition: color 0.3s ease;
}

.custom-close-btn:hover {
    color: #e74c3c;
}

    /* كل الـ CSS السابق يفضل كما هو */










    .single-product-page {
        direction: rtl;
        background: #ffffff;
        min-height: 100vh;
        padding: 30px 0;
    }

    .product-main-card {
        background: white;
        border-radius: 20px;
        box-shadow: rgb(228, 228, 228) 0px 0px 20px;
        overflow: hidden;
        margin-bottom: 40px;
        transition: transform 0.3s ease;
        border: 1px solid #f8f9fa;
    }

    .product-main-card:hover {
        transform: translateY(-5px);
        box-shadow: rgb(228, 228, 228) 0px 5px 25px;
    }

    .product-image-section {
        position: relative;
        padding: 30px;
        background: linear-gradient(135deg, #f8f9fa 0%, #f8f9fa 100%);
        border-radius: 5%;
    }

    .main-product-image {
        width: 100%;
        max-width: 400px;
        height: 400px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: rgb(228, 228, 228) 0px 5px 15px;
        border: 3px solid white;
    }

    .product-info-section {
        padding: 40px 30px;
        background: white;
    }

    .product-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
        border-bottom: 3px solid #F28123;
        padding-bottom: 10px;
    }

    .product-category {
        background: #f8f9fa;
        color: #F28123;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 20px;
        border: 1px solid #F28123;
    }

    .product-price {
        font-size: 2.5rem;
        font-weight: 700;
        color: #F28123;
        margin: 20px 0;
    }

    .product-price .currency {
        font-size: 1.5rem;
        color: #7f8c8d;
    }

    .product-description {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #5d6d7e;
        margin-bottom: 30px;

        padding-right: 15px;
    }

    .product-stock {
        font-size: 1.1rem;
        margin-bottom: 25px;
        color: #5d6d7e;
    }

    .stock-available {
        color: #27ae60;
        font-weight: 600;
    }

    .stock-low {
        color: #e74c3c;
        font-weight: 600;
    }

    .add-to-cart-btn {
        background: linear-gradient(135deg, #F28123, #e67e22);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(242, 129, 35, 0.3);
    }

    .add-to-cart-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(242, 129, 35, 0.4);
        background: linear-gradient(135deg, #e67e22, #d35400);
        color: white;
    }

    .additional-images-section {
        margin-top: 50px;
    }

    /* ----------------------------- */
    .product-description{
    margin-bottom: 0px !important;
    padding-right: 0px !important;
    }
    .product-price {
     margin: 0px !important;
    }

    .section-title-1 {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .section-title-1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        right: 50%;
        transform: translateX(50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(135deg, #F28123, #e67e22);
        border-radius: 2px;
    }

    .additional-image-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: rgb(228, 228, 228) 0px 0px 20px;
        transition: all 0.3s ease;
        margin-bottom: 30px;
        border: 1px solid #f8f9fa;
        cursor: pointer;
    }

    .additional-image-card:hover {
        transform: translateY(-8px);
        box-shadow: rgb(228, 228, 228) 0px 8px 25px;
    }

    .additional-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;

    }

    .additional-image-card:hover .additional-image {
        transform: scale(1.05);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(242, 129, 35, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .additional-image-card:hover .image-overlay {
        opacity: 1;
    }

    .view-image-btn {
        background: white;
        color: #F28123;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .view-image-btn:hover {
        background: #F28123;
        color: white;
    }

    .product-features {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        margin-top: 30px;
        border: 1px solid #e9ecef;
    }

    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        font-size: 1rem;
        color: #2c3e50;
    }

    .feature-item i {
        color: #F28123;
        margin-left: 10px;
        font-size: 1.2rem;
    }

    /* تحسينات للشاشات الصغيرة */
    @media (max-width: 768px) {
        .product-title {
            font-size: 1.8rem;
        }

        .product-price {
            font-size: 2rem;
        }

        .main-product-image {
            height: 300px;
        }

        .product-image-section,
        .product-info-section {
            padding: 20px;
        }
    }

    /* تحسينات للمودال - الجديد */
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        left:7px;
        object-fit: contain;
background-color: #fff; /* أو لون الخلفية اللي عايزه */
    }

    .modal-header {
        direction: rtl;
        border-bottom: 1px solid #e9ecef;
        padding: 15px 20px;
        align-items: center;

    }

    .modal-title {
        font-weight: 600;
        color: #2c3e50;
        font-size: 1.2rem;
    }

    .btn-close {
        margin: 0;
        padding: 0.5rem;
        background: transparent;
        border: none;
        font-size: 1.2rem;
    }

    .modal-body {
        padding: 0;
        text-align: center;
        background: #f8f9fa;
    }

    .modal-image {
        max-width: 90%;
        max-height: 70vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 10px;
        margin: 20px auto;
        display: block;
    }

    /* إخفاء الـ footer */
    .modal-footer {
        display: none;
    }
</style>

<div class="single-product-page mt-5">
    <div class="container">
        <!-- البطاقة الرئيسية للمنتج -->
        <div class="product-main-card">
            <div class="row align-items-center">
                <!-- قسم الصورة -->
                <div class="col-lg-6 pr-5">
                    <div class="product-image-section text-center">
                        <img src="{{ asset($product->imagepath) }}"
                             alt="{{ $product->name }}"
                             class="main-product-image">
                    </div>
                </div>

                <!-- قسم المعلومات -->
                <div class="col-lg-6" style="text-align: right">
                    <div class="product-info-section">
                        <h1 class="product-title">{{ $product->name }}</h1>

                        <div class="product-category">
                            <i class="fas fa-tag"></i> {{ $product->category->name }}
                        </div>

                        <div class="product-price">
                            {{ $product->price }} <span class="currency">ج.م</span>
                        </div>

                        <div class="product-stock">
                            <strong>الكمية المتاحة : </strong>
                            <span class="{{ $product->quantity > 10 ? 'stock-available' : 'stock-low' }}">
                                {{ $product->quantity }} قطعة
                            </span>
                        </div>

                        <p class="product-description">
                            {{ $product->description }}
                        </p>

                        <!-- ميزات إضافية -->
                        <div class="product-features">
                            <div class="feature-item">
                                <i class="fas fa-shipping-fast"></i>
                                <span>شحن سريع خلال 24 ساعة</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-undo-alt"></i>
                                <span>إرجاع مجاني خلال 14 يوم</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>ضمان الجودة لمدة عام</span>
                            </div>
                        </div>

                        <div class="single-product-form mt-4" style="text-align:left">
                            <a href="/addproducttocart/{{ $product->id }}" class="btn add-to-cart-btn">
                                <i class="fas fa-shopping-cart"></i> إضافة إلى السلة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- الصور الإضافية -->
        @if($product->productphotos->count() > 0)
        <div class="additional-images-section">
            <h2 class="section-title-1">صور إضافية للمنتج</h2>
            <div class="row justify-content-center">
                @foreach ($product->productphotos as $item)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="additional-image-card" onclick="openImageModal('{{ asset($item->imagepath) }}')">
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset($item->imagepath) }}"
                                 alt="صورة إضافية للمنتج"
                                 class="additional-image">
                            <div class="image-overlay">
                                <span class="btn view-image-btn">
                                    <i class="fas fa-expand"></i> عرض الصورة
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>


<!-- مودال معدل -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">صورة المنتج</h5>
                <button type="button" class="custom-close-btn" data-bs-dismiss="modal" aria-label="Close">
    <i class="fas fa-times"></i>
</button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="صورة مكبرة للمنتج" class="modal-image">
            </div>
            <!-- تم إخفاء الـ footer -->
        </div>
    </div>
</div>
 <div class="section-title" style="text-align: center">
                        <h3><span class="orange-text">منتجات </span> ذات صلة</h3>
                    </div>
<div class="container ">
 <div class="row">

                @foreach ($relatedProducts as $item)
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
            </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modalEl = document.getElementById('imageModal');
  if (!modalEl) return;

  // نحفظ الـ instance في متغير عام
  let imageModalInstance = null;

  // دالة فتح المودال
  window.openImageModal = function (imageSrc) {
    const modalImage = document.getElementById('modalImage');
    if (modalImage) modalImage.src = imageSrc;

    if (!imageModalInstance) {
      imageModalInstance = new bootstrap.Modal(modalEl);
    }
    imageModalInstance.show();
  };

  // عند الضغط على الصورة يفتح المودال
  document.querySelectorAll('.additional-image-card').forEach(card => {
    card.addEventListener('click', function () {
      const img = this.querySelector('img');
      if (img && img.src) openImageModal(img.src);
    });
  });

  // عند الضغط خارج الصورة يقفل المودال
  modalEl.addEventListener('click', function (e) {
    if (e.target === this && imageModalInstance) {
      imageModalInstance.hide();
    }
  });

  // زر × يقفل المودال
  document.querySelectorAll('.custom-close-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (imageModalInstance) {
        imageModalInstance.hide();
      }
    });
  });

  // هنا نمنع حركة الصفحة يمين وشمال
  document.addEventListener('shown.bs.modal', function () {
    document.body.style.overflowY = 'scroll';
    document.body.style.paddingRight = '0px';
  });

  document.addEventListener('hidden.bs.modal', function () {
    document.body.style.overflowY = 'scroll';
    document.body.style.paddingRight = '0px';
  });
});
</script>







@endsection
