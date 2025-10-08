<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{env('APP_NAME')}} | HOME</title>
   <meta name="description" content="Limelight Moneylink Services Limited offers fast, reliable, and affordable loans across Zambia. From payroll-based loans to business and collateral loans, we help individuals and companies access flexible financing with quick approvals and personalized service. Apply today and get funded with ease!">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Open Graph for Social Media -->
<meta property="og:title" content="Limelight Moneylink Services Limited - Fast, Reliable Loans in Zambia">
<meta property="og:description" content="Access quick, secure, and affordable loans with Limelight Moneylink Services Limited. Apply online and get approved fast.">
<meta property="og:image" content="{{ asset('landing_page/img/loan-preview.jpg') }}">
<meta property="og:url" content="https://www.limelightmoneylink.com">
<meta property="og:type" content="website">

<!-- WhatsApp Contact Icons -->
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('landing_page/img/favicon.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('landing_page/img/apple-touch-icon.png') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('landing_page/img/favicon.png') }}">

<!-- WhatsApp Chat Widget (Optional Floating Button) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.whatsapp-float {
  position: fixed;
  width: 60px;
  height: 60px;
  bottom: 25px;
  right: 25px;
  background-color: #25D366;
  color: #fff;
  border-radius: 50px;
  text-align: center;
  font-size: 28px;
  box-shadow: 2px 2px 3px #999;
  z-index: 1000;
}
.whatsapp-float i {
  margin-top: 16px;
}
</style>

<a href="https://wa.me/260975570214" target="_blank" class="whatsapp-float">
  <i class="fab fa-whatsapp"></i>
</a>

    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="{{asset('landing_page/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/nice-select.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/gijgo.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/slick.css')}}">
    <link rel="stylesheet" href="{{asset('landing_page/css/slicknav.css')}}">

    <link rel="stylesheet" href="{{asset('landing_page/css/style.css')}}">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
</head>

<body>
@include('sweetalert::alert')
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <!-- header-start -->
    <header>
        <div class="header-area ">
            <div id="sticky-header" class="main-header-area">
                <div class="container-fluid ">
                    <div class="header_bottom_border">
                        <div class="row align-items-center">
                            <div class="col-xl-3 col-lg-2">
                                <div class="logo">
                                    <a href="{{'/'}}">
                                        <img src="{{asset('landing_page/img/logo.png')}}" alt="" width="130" height="50">
                                    </a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-7">
                                <div class="main-menu  d-none d-lg-block">
                                    <nav>
                                        <ul id="navigation">
                                            <li><a href="{{'/'}}">home</a></li>
                                            <li><a href="#about">About</a></li>
                                            <li><a href="{{'payroll'}}">Payroll Loans</a></li>
                                            <!-- <li><a href="{{route('login')}}">Login</a></li> -->
                                            <li><a href="#contact">Contact</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 d-none d-lg-block">
                                <div class="Appointment">
                                    <div class="phone_num d-none d-xl-block">
                                        <a href="#"> <i class="fa fa-phone"></i>+260 975570214</a>
                                    </div>
                                    <div class="d-none d-lg-block">
                                        <a class="boxed-btn4" href="mailto:info@limelightmoneylink.com">Email Us</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mobile_menu d-block d-lg-none"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </header>
    <!-- header-end -->

    <!-- slider_area_start -->
    <div class="slider_area">
        <div class="single_slider  d-flex align-items-center slider_bg_1">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-7 col-md-6">
                        <div class="slider_text">
                            <h3 class="wow fadeInRight" data-wow-duration="1s" data-wow-delay=".1s">Get your loan
                                instantly with {{env('APP_NAME')}}</h3>
                            <div class="sldier_btn wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".2s">
                                <a href="#" class="boxed-btn3">Contact Us</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <div class="payment_form white-bg wow fadeInDown" data-wow-duration="1.2s" data-wow-delay=".2s">
                            <div class="info text-center">
                                <h4>How much do you want?</h4>
                                <p>We provide online instant cash loans with quick</p>
                            </div>
                            <div class="form">
                                <div class="row">
                                    <div class="col-12">
                                        
                                        <div class="single_input">
                                            Amount: <span id="loanAmount">K1000</span>
                                            <input id="loanAmountSlider" class="slider" type="range" step="500" min="200" max="50000" value="1000" oninput="updateAmount()"/>
                                           
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="single_input">
                                            <select class="wide" id="duration">
                                                <option data-display="Month">Month</option>
                                                <option value="1">3 Month</option>
                                                <option value="2">6 Month</option>
                                                <option value="3">9 Month</option>
                                                <option value="4">12 Month</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p>Total Repayment: <span id="totalPayment">K0</span><br/>
                            Interest Fee @20% rate: <span id="interestPayment">K0</span>
                        </p>
                            <div class="submit_btn">
                                <button class="boxed-btn3" type="submit" onclick="calculateRepayment()">Calculate </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider_area_end -->
    <script>
        function updateAmount() {
            var amount = document.getElementById('loanAmountSlider').value;
            document.getElementById('loanAmount').innerText = 'K' + amount;
        }
    
        function calculateRepayment() {
            var amount = document.getElementById('loanAmountSlider').value;
            var duration = document.getElementById('duration').value;
            var interestRate = 0.20; // 20% interest rate
            var interestAmount = amount * interestRate;
            var totalPayment = (parseFloat(amount) + parseFloat(interestAmount)).toFixed(2);
            document.getElementById('totalPayment').innerText = 'K' + totalPayment;
            document.getElementById('interestPayment').innerText = 'K' + interestAmount;
        }
    </script>
    <!-- service_area_start  -->
    <div class="service_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center mb-90">
                        <span class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".1s"></span>
                        <h3 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">What we offer for you</h3>
                        <p class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">We provide online instant
                            cash loans with quick approval that suit your term</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single_service wow fadeInLeft" data-wow-duration="1.2s" data-wow-delay=".5s">
                        <div class="service_icon_wrap text-center">
                            <div class="service_icon ">
                                <img src="{{asset('landing_page/img/svg_icon/service_1.png')}}" alt="">
                            </div>
                        </div>
                        <div class="info text-center">
                            <span>Payroll Based Loan</span>
                            <h3>k500 - k150000</h3>
                        </div>
                        <div class="service_content">
                            <ul>
                                <li> Borrow - k1000 over 3 months </li>
                                <li> Interest rate - 20% monthly</li>
                                <li>Total amount payable - K1200</li>
                                <li>No hidden fees</li>
                            </ul>
                            <div class="apply_btn">
                                <button class="boxed-btn3" type="submit"><a href="">Contact Us</a></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single_service wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                        <div class="service_icon_wrap text-center">
                            <div class="service_icon ">
                                <img src="{{asset('landing_page/img/svg_icon/service_2.png')}}" alt="">
                            </div>
                        </div>
                        <div class="info text-center">
                            <span>Collateral Based Loan</span>
                            <h3>K3000 - K100000</h3>
                        </div>
                        <div class="service_content">
                            <ul>
                                <li> Borrow - K3000 over 3 months </li>
                                <li> Interest rate - K600 per month</li>
                                <li>Total amount payable - K3,300</li>
                                <li>No hidden fees</li>
                            </ul>
                            <div class="apply_btn">
                                <button class="boxed-btn3" type="submit"><a href="">Contact Us</a></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single_service wow fadeInRight" data-wow-duration="1.2s" data-wow-delay=".5s">
                        <div class="service_icon_wrap text-center">
                            <div class="service_icon ">
                                <img src="{{asset('landing_page/img/svg_icon/service_3.png')}}" alt="">
                            </div>
                        </div>
                        <div class="info text-center">
                            <span>Busines Loan</span>
                            <h3>K100 - K20000</h3>
                        </div>
                        <div class="service_content">
                            <ul>
                                <li> Borrow - K400 over 3 months </li>
                                <li> Interest rate - K80 per month</li>
                                <li>Total amount payable - K480</li>
                                <li>No hidden fees</li>
                            </ul>
                            <div class="apply_btn">
                                <button class="boxed-btn3" type="submit">Boost your Business</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service_area_end  -->

    <!-- about_area_start  -->
    <div class="about_area" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="about_img wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".3s">
                        <img src="{{asset('landing_page/img/about/about.png')}}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="about_info pl-68">
                        <div class="section_title wow fadeInUp" data-wow-duration="1.2s" data-wow-delay=".3s">
                            <h3>Why Choose Us?</h3>
                        </div>
                        <p class="wow fadeInUp" data-wow-duration="1.2s" data-wow-delay=".4s">We offer clear and frictionless consumer credit loans to help you with whatever you need — from getting extra cash for your studies to buying your dream car. {{env('APP_NAME')}} Credit is designed to make the process as easy as possible, with a payment plan to set out monthly installments that suit you.</p>
                        <div class="about_list">
                            <ul>
                                <li class="wow fadeInRight" data-wow-duration="1s" data-wow-delay=".5s">Loans with quick
                                    approval.</li>
                                <li class="wow fadeInRight" data-wow-duration="1s" data-wow-delay=".6s">Customize a loan
                                    based on the amount.</li>
                                <li class="wow fadeInRight" data-wow-duration="1s" data-wow-delay=".7s">Good credit
                                    profile and you have built your loan.</li class="wow fadeInRight"
                                    data-wow-duration="1s" data-wow-delay=".8s">
                                <li class="wow fadeInRight" data-wow-duration="1s" data-wow-delay=".9s">We provide
                                    online instant cash loans.</li>
                            </ul>
                        </div>
                        <!-- <div class="about_btn wow fadeInRight" data-wow-duration="1.3s" data-wow-delay=".5s">
                            <a class="boxed-btn3" href="apply.html">About Us</a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about_area_end  -->

    <div class="works_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center mb-90">
                        <span class="wow lightSpeedIn" data-wow-duration="1s" data-wow-delay=".1s"></span>
                        <h3 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">How it Works</h3>
                        <p class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">We provide online instant
                            cash loans with quick approval that suit your term</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="single_works wow fadeInUp" data-wow-duration="1s" data-wow-delay=".4s">
                        <span>
                            01
                        </span>
                        <h3>Apply for loan</h3>
                        <p>We will customize a loan based on the
                            amount of cash your company need term</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="single_works wow fadeInUp" data-wow-duration="1s" data-wow-delay=".5s">
                        <span>
                            02
                        </span>
                        <h3>Application review</h3>
                        <p>After careful review, confirm your payment plan with an electronic signature</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="single_works wow fadeInUp" data-wow-duration="1s" data-wow-delay=".6s">
                        <span>
                            03
                        </span>
                        <h3>Get funding fast</h3>
                        <p>You will automatically receive the money into your account.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
   
    <div class="apply_loan overlay">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-7">
                    <div class="loan_text wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".3s">
                        <h3>Apply for a payroll based Loan, business loan or secured/collateral based loan
                            </h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5">
                    <div class="loan_btn wow fadeInUp" data-wow-duration="1.2s" data-wow-delay=".4s">
                        <a class="boxed-btn3" href="{{'payroll'}}">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer start -->
    <footer class="footer" id="footer">
        <div class="footer_top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-md-6 col-lg-3">
                        <div class="footer_widget wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                            <div class="footer_logo">
                                <a href="#">
                                   <img src="{{asset('landing_page/img/logo.png')}}" alt="" width="130" height="50">
                                </a>
                            </div>
                            <p>
                                info@limelightmoneylinkservices.com <br>
                                +260 975570214 <br>
                                Lusaka
                            </p>
                            <div class="socail_links">
                                <ul>
                                    <li>
                                        <a href="#">
                                            <i class="ti-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-google-plus"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-instagram"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 col-lg-3">
                        <div class="footer_widget wow fadeInUp" data-wow-duration="1.1s" data-wow-delay=".4s">
                            <h3 class="footer_title">
                                Services
                            </h3>
                            <ul>
                                <li><a href="#">Payroll Based Loans</a></li>
                                <li><a href="#">Business Loans</a></li>
                                <li><a href="#">Collateral Based Loans</a></li>
                                
                            </ul>

                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 col-lg-2">
                        <div class="footer_widget wow fadeInUp" data-wow-duration="1.2s" data-wow-delay=".5s">
                            <h3 class="footer_title">
                                Useful Links
                            </h3>
                            <ul>
                                <li><a href="#about">About</a></li>
                                <li><a href="mailto:info@moneylinkservices.com">Email</a></li>
                                <li><a href="#contact">Contact</a></li>
                                <li><a href="#">Support</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-lg-4">
                        <div class="footer_widget wow fadeInUp" data-wow-duration="1.3s" data-wow-delay=".6s">
                            <h3 class="footer_title">
                                Subscribe
                            </h3>
                            <form action="{{route('subscribe')}}" method="POST" class="newsletter_form">
							@csrf
                                <input type="email" name="email" placeholder="Enter your mail">
                                <button type="submit">Subscribe</button>
                            </form>
                            <p class="newsletter_text">Subscribe to recieve our latest promotions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copy-right_text wow fadeInUp" data-wow-duration="1.4s" data-wow-delay=".3s">
            <div class="container">
                <div class="footer_border"></div>
                <div class="row">
                    <div class="col-xl-12">
                        <p class="copy_right text-center">
                           
                            Copyright &copy;
                            <script>document.write(new Date().getFullYear());</script> All rights reserved | This
                           website is powered by <a
                                href="" target="_blank">MACROIT INFORMATION TECHNOLOGY</a>
                           
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--/ footer end  -->

    <!-- link that opens popup -->
    <!-- JS here -->
    <script src="{{asset('landing_page/js/vendor/modernizr-3.5.0.min.js')}}"></script>
    <script src="{{asset('landing_page/js/vendor/jquery-1.12.4.min.js')}}"></script>
    <script src="{{asset('landing_page/js/popper.min.js')}}"></script>
    <script src="{{asset('landing_page/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('landing_page/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('landing_page/js/isotope.pkgd.min.js')}}"></script>
    <script src="{{asset('landing_page/js/ajax-form.js')}}"></script>
    <script src="{{asset('landing_page/js/waypoints.min.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('landing_page/js/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{asset('landing_page/js/scrollIt.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.scrollUp.min.js')}}"></script>
    <script src="{{asset('landing_page/js/wow.min.js')}}"></script>
    <script src="{{asset('landing_page/js/nice-select.min.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.slicknav.min.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('landing_page/js/plugins.js')}}"></script>
    <script src="{{asset('landing_page/js/gijgo.min.js')}}"></script>
    <script src="{{asset('landing_page/js/slick.min.js')}}"></script>



    <!--contact js-->
    <script src="{{asset('landing_page/js/contact.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.ajaxchimp.min.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.form.js')}}"></script>
    <script src="{{asset('landing_page/js/jquery.validate.min.js')}}"></script>
    <script src="{{asset('landing_page/js/mail-script.js')}}"></script>


    <script src="{{asset('landing_page/js/main.js')}}"></script>
</body>

</html>