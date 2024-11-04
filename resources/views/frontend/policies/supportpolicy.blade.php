@extends('frontend.layouts.app')

@section('meta_title'){{ $page->meta_title }}@stop

@section('meta_description'){{ $page->meta_description }}@stop

@section('meta_keywords'){{ $page->tags }}@stop

@section('meta')
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="{{ $page->meta_title }}">
    <meta itemprop="description" content="{{ $page->meta_description }}">
    <meta itemprop="image" content="{{ uploaded_asset($page->meta_img) }}">

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="website">
    <meta name="twitter:site" content="@publisher_handle">
    <meta name="twitter:title" content="{{ $page->meta_title }}">
    <meta name="twitter:description" content="{{ $page->meta_description }}">
    <meta name="twitter:creator" content="@author_handle">
    <meta name="twitter:image" content="{{ uploaded_asset($page->meta_img) }}">

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $page->meta_title }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ URL($page->slug) }}" />
    <meta property="og:image" content="{{ uploaded_asset($page->meta_img) }}" />
    <meta property="og:description" content="{{ $page->meta_description }}" />
    <meta property="og:site_name" content="{{ env('APP_NAME') }}" />
    <style>
    * {
    margin: 0;
    padding: 0;
    border: none;
    font-family: sans-serif;
}

body {
    letter-spacing: 0.1px;
}

.breadcrumbs {
    background: #f2f4f5;
}

.bread-cont a {

    color: #616262;
    font-size: .9em;
    font-weight: 300;
    list-style: none;
    text-decoration: none;
    background-color: transparent;
}

.bread-cont a:hover {
    color: #b35700;
    text-decoration: none;
}

.m_right {
    margin-right: 10px;
}

.heading {
    font-size: 1.6rem;
    color: #292f38;
    margin-bottom: 25px;
}

.bread-cont ul {
    list-style: none;
    text-decoration: none;
    display: flex;
}

.iconGroup {
    display: flex;
    font-size: .9em;
    margin: 10px;
}


.iconGroup .details span {
    display: block;
    color: #696e6e;
    font-size: .9em;
}

.iconGroup a {
    display: block;
    color: #696e6e;
    font-size: .9em;
    text-decoration: none;
}

.iconGroup a:hover {
    color: #b35700;
    text-decoration: none;
}

.form-row p {
    color: #696e6e;
    font-size: .9em;
}

.m_bottom {
    color: #696e6e;
    font-size: .9em;
}

/*.iconGroup .details span:nth-child(1){
	text-transform: uppercase;
	color: #ccc;
}*/


.feature-icons {
    margin-top: 50px;
}

.feature-icons .feature-item {
    text-align: center;
    margin-bottom: 30px;
}

.feature-item a{
    color: #e46c0a;
    font-size: 15px;
}

.feature-item a:hover {
    color: #b35700;
    text-decoration: none;
}

.feature-icons .feature-item img {
    width: 50px;
    margin-bottom: 15px;
}

.img-size {
    width: 100px !important;
    height: 100px;
}
</style>
@endsection

@section('content')

<section class="pt-4 mb-4">
    <div class="container text-center">
        <div class="row">
            <div class="col-lg-6 text-center text-lg-left">
                <h1 class="fw-600 h4">{{ $page->getTranslation('title') }}</h1>
            </div>
            <div class="col-lg-6">
                <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                    <li class="breadcrumb-item opacity-50">
                        <a class="text-reset" href="{{ route('home') }}">{{ translate('Home')}}</a>
                    </li>
                    <li class="text-dark fw-600 breadcrumb-item">
                        <a class="text-reset" href="{{ route('supportpolicy') }}">"{{ translate('Support Policy') }}"</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="mb-4">
    <div class="container">
        <div class="p-4 bg-white rounded shadow-sm overflow-hidden mw-100 text-left">
        <section class="col-lg-12 col-md-12 col-sm-12">
                   
                    <div class="map_container shadow embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3621.0377536603223!2d67.03349551452989!3d24.828382484069102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33dc81730c023%3A0xbd0f9f118cfe3d49!2sMuller+%26+Phipps+Pakistan+Ltd!5e0!3m2!1sen!2s!4v1541180573674"
                            width="100%" height="700" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>

                    <div class="row clearfix">
                        <div class="col-lg-4 col-md-4 col-sm-4 mt-5">

                            <div class="iconGroup">
                                <div class="icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="details">
                                    <span class="pl-3">1st &amp; 3rd Floor, Uzma Court,
                                        <br>
                                        Main Clifton Road, Block-8, Kehkashan,<br> Karachi, Pakistan.</span>
                                </div>
                            </div>

                            <div class="iconGroup">
                                <div class="icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="details">
                                    <span class="pl-3">2nd, 3rd &amp; 4th Floor, Dean Arcade,
                                        <br>
                                        Main Clifton Road, Block-8, Kehkashan,<br> Karachi, Pakistan.</span>
                                </div>
                            </div>

                            <div class="iconGroup">
                                <div class="icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="details">
                                    <span class="pl-3">+92 021-35867501 - 3 </span>
                                </div>
                            </div>

                            <div class="iconGroup">
                                <div class="icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <a class="details pl-3" href="mailto:care@apptak.pk">care@apptak.pk</a>
                            </div>

                            <div class="iconGroup">
                                <div class="icon">
                                    <i class="fa fa-clock-o f_left color_dark"></i>
                                </div>
                                <div class="details">
                                    <span class="pl-3">Monday - Friday: 09.00-17.30
                                        <br>
                                        Saturday - Sunday: closed </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-8 p-5">
                            <h2 class="heading">EMAIL US</h2>
                            <p class="m_bottom">All fields with <span style="color: red;">*</span> are required.</p>

                            <form action="{{ route('contactus') }}" method="POST">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <p>Your Name <span style="color: red;">*</span></p>
                                        <input type="text" class="form-control" required  placeholder="Name ">

                                    </div>
                                    <div class="form-group col-md-6">
                                        <p>Email <span style="color: red;">*</span></p>
                                        <input type="email" class="form-control" required  placeholder="Email Address">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <p>Subject <span style="color: red;">*</span></p>
                                        <input type="text" class="form-control" required  placeholder="Subject">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <p>Message <span style="color: red;">*</span></p>
                                        <textarea class="form-control" required rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-12 ">
                                        <button type="submit"
                                            class="btn btn-light text-secondary shadow-sm">Send</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </section>
        </div>
    </div>
</section>
<script src="https://kit.fontawesome.com/9aacfc285c.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
        crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
        crossorigin="anonymous"></script>
@endsection
