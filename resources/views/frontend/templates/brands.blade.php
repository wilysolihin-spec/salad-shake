<!-- ============================================== BRANDS CAROUSEL ============================================== -->
<div id="brands-carousel" class="logo-slider wow fadeInUp">
    <div class="logo-slider-inner">
        <div id="brand-slider" class="owl-carousel brand-slider custom-carousel owl-theme">

            {{-- mengambil data brand --}}
            @php
            $brands = App\Models\Brand::latest()->limit(6)->get();
            @endphp

            @foreach ($brands as $brand)
            <div class="item m-t-15">
                <a href="#" class="image">
                    <img style="width: 150px" data-echo="{{ asset($brand->brand_image) }}" src="{{ asset($brand->brand_image) }}" alt="" class="hover-animate">
                </a>
            </div>
            <!--/.item-->
            @endforeach
        </div>
        <!-- /.owl-carousel #logo-slider -->
    </div>
    <!-- /.logo-slider-inner -->
</div>
<!-- /.logo-slider -->
<!-- ============================================== BRANDS CAROUSEL : END ============================================== -->

<style>
    /* Tambahkan animasi hover */
    .hover-animate {
        transition: all 0.3s ease;
        filter: grayscale(100%);
        opacity: 0.8;
    }
    
    .hover-animate:hover {
        transform: scale(1.1);
        filter: grayscale(0%);
        opacity: 1;
    }
    
    /* Animasi untuk logo yang bergerak */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
        100% { transform: translateY(0px); }
    }
    
    .logo-slider .item {
        animation: float 3s ease-in-out infinite;
    }
    
    /* Delay animasi untuk masing-masing item */
    .logo-slider .item:nth-child(1) { animation-delay: 0s; }
    .logo-slider .item:nth-child(2) { animation-delay: 0.5s; }
    .logo-slider .item:nth-child(3) { animation-delay: 1s; }
    .logo-slider .item:nth-child(4) { animation-delay: 1.5s; }
    .logo-slider .item:nth-child(5) { animation-delay: 2s; }
    .logo-slider .item:nth-child(6) { animation-delay: 2.5s; }
</style>

<script>
    $(document).ready(function(){
        // Inisialisasi Owl Carousel dengan autoplay
        $("#brand-slider").owlCarousel({
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000, // Waktu perpindahan slide (3 detik)
            autoplayHoverPause: true, // Pause saat hover
            responsive: {
                0: {
                    items: 2
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 6
                }
            },
            nav: false,
            dots: false,
            animateOut: 'fadeOut',
            animateIn: 'fadeIn',
            smartSpeed: 1000 // Kecepatan transisi
        });
    });
</script>
