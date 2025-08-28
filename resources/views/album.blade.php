@include('layout.header')
<style>
    /*** Gallery ***/
    .gallery .gallery-item {
        position: relative;
        overflow: hidden;
    }

    .gallery .gallery-item img {
        transition: .5s;
    }

    .gallery .gallery-item:hover img {
        transform: scale(1.2);
    }

    .gallery .gallery-icon {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 0;
        height: 0;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, .7);
        transition: .5s;
        z-index: 1;
    }

    .gallery .gallery-item:hover .gallery-icon {
        width: 100%;
        height: 100%;
    }

    .gallery .gallery-icon .btn {
        opacity: 0;
        transition: .5s;
    }

    .gallery .gallery-item:hover .gallery-icon .btn {
        opacity: 1;
        transition-delay: .5s;
    }

    .title {
        font-size: 60px;
        font-family: "BebasNeueBook", sans-serif;
        color: #131313;
        font-weight: 400;
        line-height: 80px;
        letter-spacing: 5.6px;
        margin-bottom: 20px;
    }

    .description {
        font-size: 14px;
        line-height: 28px;
        font-family: "Libre Baskerville", sans-serif;
        color: #888888;
        max-width: 430px;
        margin: auto;
        letter-spacing: 1.12px;
    }

    .subtitle {
        font-family: "Montserrat";
        font-size: 12px;
        line-height: 20px;
        letter-spacing: 2.4px;
        color: #c0af94;
        font-style: normal;
        font-weight: 400;
        margin-bottom: 30px;
        -webkit-font-smoothing: antialiased;
    }
</style>



<!-- Gallery Start -->
<div class="container-fluid gallery py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.2s">
            <h1 class="title">Album</h1>
            <h1 class="mb-5 description">Explore Our Gallery</h1>
        </div>
        <div class="row g-0">
            <div class="col-md-6 wow fadeIn p-0" data-wow-delay="0.2s">
                <div class="gallery-item h-100">
                    <img src="images/restaurant.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.restaurant') }}" class="btn btn-primary">
                            <p>RESTAURANT</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 wow fadeIn p-0" data-wow-delay="0.4s">
                <div class="gallery-item h-100">
                    <img src="images/food.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.food') }}" class="btn btn-primary">
                            <p>FOOD</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 wow fadeIn p-0" data-wow-delay="0.6s">
                <div class="gallery-item h-100">
                    <img src="images/accessories.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.accessories') }}" class="btn btn-primary">
                            <p>ACCESSORIES</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 wow fadeIn p-0" data-wow-delay="0.2s">
                <div class="gallery-item h-100">
                    <img src="images/juices.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.juice') }}" class="btn btn-primary">
                            <p>JUICES</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 wow fadeIn p-0" data-wow-delay="0.4s">
                <div class="gallery-item h-100">
                    <img src="images/interior.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.interior') }}" class="btn btn-primary">
                            <p>INTERIOR</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 wow fadeIn p-0" data-wow-delay="0.6s">
                <div class="gallery-item h-100">
                    <img src="images/other.jpg" class="img-fluid w-100 h-100" alt="">
                    <div class="gallery-icon">
                        <a href="{{ route('category.other') }}" class="btn btn-primary">
                            <p>OTHER</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Gallery End -->

@include('layout.footer')
