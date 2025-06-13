@extends('frontend.layouts.app')

@section('content')

<section class="mb-4">
    <div class="container mt-4">

        <section class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">

            <div class="container">
                <div class="row justify-content-md-center">
                    <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                        <h2 class="mb-4 text-center " style="font-weight: 600;">Frequently Asked Questions</h2>
                        <p class="text-secondary text-center lead fs-4">Welcome to our FAQ page, your one-stop resource for answers to commonly asked questions.</p>
                        <p class="mb-5 text-center">Whether you're a new customer looking to learn more about what we offer or a long-time user seeking clarification on specific topics, this page has clear and concise information about our products and services.</p>

                        <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark">
                    </div>
                </div>
            </div>


            <div class="">
                <div class="container">
                    <div class="mt-1 row justify-content-center">
                        <div class="col-11 col-xl-10">
                            <div class="d-flex align-items-end mb-3">
                                <h4 class="m-0 d-flex align-items-center">
                                    <i class="bi bi-person mr-2" style="font-size: 1.6rem;"></i>
                                    Your Account
                                </h4>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading1">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse1" aria-expanded="false" aria-controls="faqAccountCollapse1">
                                                How do I create an account?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse1" class="collapse" aria-labelledby="faqAccountHeading1" data-parent="#faqAccount">
                                        <div class="card-body">
                                            <p>To create an account, visit the website or application and look for a "registration" button. Follow the instructions to enter your information and create a username and password.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount1">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading2">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse2" aria-expanded="false" aria-controls="faqAccountCollapse2">
                                                What should I do if I forget my password?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse2" class="collapse" aria-labelledby="faqAccountHeading2" data-parent="#faqAccount1">
                                        <div class="card-body">
                                            <p>Tap on "Forgot Password" on the login screen, enter your registered email or phone number, and follow the instructions sent to reset your password.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount2">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading3">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse3" aria-expanded="false" aria-controls="faqAccountCollapse3">
                                                How can I update my personal details?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse3" class="collapse" aria-labelledby="faqAccountHeading3" data-parent="#faqAccount2">
                                        <div class="card-body">
                                            <p>You can update your name, address, or phone number by navigating to the “Account” section, selecting "Edit Profile," and making the necessary changes.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount3">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading4">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse4" aria-expanded="false" aria-controls="faqAccountCollapse4">
                                                How do I delete my AppTak account?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse4" class="collapse" aria-labelledby="faqAccountHeading4" data-parent="#faqAccount3">
                                        <div class="card-body">
                                            <p>To delete your account, visit the “Settings” section in your account and choose the option to delete. Alternatively, you can contact customer support for further guidance.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mt-5 row justify-content-center">
                        <div class="col-11 col-xl-10">
                            <div class="d-flex align-items-end mb-3">
                                <h4 class="m-0 d-flex align-items-center">
                                    <i class="bi bi-cart mr-2" style="font-size: 1.6rem;"></i>
                                    Order Placing
                                </h4>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount4">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading5">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse5" aria-expanded="false" aria-controls="faqAccountCollapse5">
                                                How do I place an order on AppTak?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse5" class="collapse" aria-labelledby="faqAccountHeading5" data-parent="#faqAccount4">
                                        <div class="card-body">
                                            <p>Browse through the available products, select the item(s) you want to purchase, add them to your cart, and proceed to checkout by providing delivery details and choosing your payment method.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount5">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading6">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse6" aria-expanded="false" aria-controls="faqAccountCollapse6">
                                                Do I need to create an account to place an order?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse6" class="collapse" aria-labelledby="faqAccountHeading6" data-parent="#faqAccount5">
                                        <div class="card-body">
                                            <p>You can order as a guest if you don't create an account. However, creating an account allows for faster checkout and order tracking.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount6">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading7">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse7" aria-expanded="false" aria-controls="faqAccountCollapse7">
                                                How do I track the status of my order?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse7" class="collapse" aria-labelledby="faqAccountHeading7" data-parent="#faqAccount6">
                                        <div class="card-body">
                                            <p>You can track your order by logging into your account (if you have one) and accessing the order history. We'll also send you email updates as your order progresses through the fulfillment process.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount7">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading8">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse8" aria-expanded="false" aria-controls="faqAccountCollapse8">
                                                What payment methods are available on AppTak?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse8" class="collapse" aria-labelledby="faqAccountHeading8" data-parent="#faqAccount7">
                                        <div class="card-body">
                                            <p>AppTak currently accepts the cash on delivery (COD) payment method.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount8">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading9">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse9" aria-expanded="false" aria-controls="faqAccountCollapse9">
                                                Do I need a prescription to purchase medicine on AppTak?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse9" class="collapse" aria-labelledby="faqAccountHeading9" data-parent="#faqAccount8">
                                        <div class="card-body">
                                            <p>Yes, you are required to upload a valid doctor’s prescription during the checkout process. Over-the-counter (OTC) medicines, however, can be purchased without a prescription.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="mt-5 row justify-content-center">
                        <div class="col-11 col-xl-10">
                            <div class="d-flex align-items-end mb-3">
                                <h4 class="m-0 d-flex align-items-center">
                                    <i class="bi bi-arrow-repeat mr-2" style="font-size: 1.6rem;"></i>
                                    Refunds & Exchanges
                                </h4>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount10">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading111">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse11" aria-expanded="false" aria-controls="faqAccountCollapse11">
                                                What is AppTak's return policy?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse11" class="collapse" aria-labelledby="faqAccountHeading11" data-parent="#faqAccount10">
                                        <div class="card-body">
                                            <p>We hope you love what you ordered. But we do not accept Product returns at this moment. It’s simple: Products ordered cannot be returned under any circumstances. For any queries contact us on:<a class="details pl-1" href="mailto:care@apptak.pk">care@apptak.pk</a></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount1">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading2">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse2" aria-expanded="false" aria-controls="faqAccountCollapse2">
                                                Do I need to create an account to place an order?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse2" class="collapse" aria-labelledby="faqAccountHeading2" data-parent="#faqAccount1">
                                        <div class="card-body">
                                            <p>You can order as a guest if you don't create an account. However, creating an account allows for faster checkout and order tracking.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount2">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading3">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse3" aria-expanded="false" aria-controls="faqAccountCollapse3">
                                                How do I track the status of my order?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse3" class="collapse" aria-labelledby="faqAccountHeading3" data-parent="#faqAccount2">
                                        <div class="card-body">
                                            <p>You can track your order by logging into your account (if you have one) and accessing the order history. We'll also send you email updates as your order progresses through the fulfillment process.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-11 col-xl-10">
                            <div class="accordion" id="faqAccount3">
                                <div class="card">
                                    <div class="card-header bg-transparent border-top border-bottom py-3" id="faqAccountHeading4">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link collapsed text-primary font-weight-bold" style="text-decoration: none;" type="button" data-toggle="collapse" data-target="#faqAccountCollapse4" aria-expanded="false" aria-controls="faqAccountCollapse4">
                                                Can I change my mind and cancel my refund or exchange request?
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="faqAccountCollapse4" class="collapse" aria-labelledby="faqAccountHeading4" data-parent="#faqAccount3">
                                        <div class="card-body">
                                            <p>If you change your mind about a refund or exchange request, please contact our customer support team as soon as possible. We will do our best to accommodate your request, but once a refund or exchange is processed, it may not be reversible.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
@endsection