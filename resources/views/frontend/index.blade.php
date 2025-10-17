<x-frontendlayout>
     <div class="full-slider">
        

         <!-- HOMEPAGE-1 SLIDER -->
         <section class="slider-1-bg">
            <div class="homepage-slider-1">
               <div class="single-slider-item">
                  <div class="container">
                     <div class="row slider-content-area">
                        <div class="col-xl-7 col-lg-7 col-md-12 col-12">
                           <div class="slider-content-element">
                              <div class="slider-content">
                                 <h2 class=" wow animated fadeInDown" data-wow-duration="1s" data-wow-delay="0.1s">Build Your Brand with power Domain Name</h2>
                                 <p class=" wow animated fadeInDown" data-wow-duration="1s" data-wow-delay="0.3s">A great domain builds trust, boosts visibility, and drives success </p>
                              </div>
                              <div class="domain-checkup  wow animated fadeInDown" data-wow-duration="2s" data-wow-delay="0.5s">
                                 <form method="POST" action="{{ route('checkDomainAvailability') }}">
                                    @csrf
                                    <div class="domain-checkup-left">
                                       <div class="input-field-row">
                                             <input type="text" class="domain-input" name="domainName" placeholder="Enter your domain here" required>
                                             
                                             <select class="nice-select" name="extension" required>
                                                <option value="com">.com</option>
                                                <option value="net">.net</option>
                                                <option value="org">.org</option>
                                                <option value="co">.co</option>
                                                <option value="io">.io</option>
                                             </select>
                                       </div>
                                    </div>
                                    <div class="domain-checkup-right">
                                       <button type="submit">Search</button>
                                    </div>
                                 </form>

                                @if($errors->any())
                                 <div class="mx-5" style="color: white;font-size: 18px;font-weight: 700;">
                                    @foreach ($errors->all() as $error)
                                          <p>{{ $error }}</p>
                                    @endforeach
                                 </div>
                              @endif




                              </div>
                              <div class="domain-tld-prices wow animated fadeInDown" data-wow-duration="2s" data-wow-delay="0.7s">
                                 <ul>
                                    <li>.com $9.00</li>
                                    <li>.net $9.50</li>
                                    <li>.org $9.50</li>
                                    <li>.us $6.99</li>
                                    <li>.me $7.50</li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                        <img src="{{asset('public/asset/img/slider-img/homepage-img-1.png')}}" alt="slider icon" class="position-img-2 wow animated fadeInRight" data-wow-duration="2s" data-wow-delay="0.3s">
                        <img src="{{asset('public/asset/img/slider-img/homepage-img-2.png')}}" alt="slider icon" class="position-img wow animated fadeInDown" data-wow-duration="2s" data-wow-delay="0.5s">
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
      <!--BRANDE AREA -->
      <section class="brand-area">
         <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="brand-inner">
                       <div class="owl-carousel all-brand-carsouel">
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                               <img src="{{asset('public/asset/img/brand-logo/brand-icon.png')}}" alt="brand-icon">
                            </div>
                          </div>
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                             <img src="{{asset('public/asset/img/brand-logo/brand-icon-2.png')}}" alt="brand-icon">
                          </div>
                          </div>
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                             <img src="{{asset('public/asset/img/brand-logo/brand-icon-3.png')}}" alt="brand-icon">
                          </div>
                          </div>
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                             <img src="{{asset('public/asset/img/brand-logo/brand-icon-4.png')}}" alt="brand-icon">
                          </div>
                          </div>
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                             <img src="{{asset('public/asset/img/brand-logo/brand-icon-5.png')}}" alt="brand-icon">
                          </div>
                          </div>
                          <div class="brand-single-item">
                            <div class="brand-single-item-cell">
                             <img src="{{asset('public/asset/img/brand-logo/brand-icon-3.png')}}" alt="brand-icon">
                          </div>
                          </div>
                       </div>
                    </div>
                </div>
            </div>
         </div>
      </section>
      <!--BRANDE AREA  END-->
      <!-- BLOG-1 -->
      <section class="blog-1-area about-blog">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="section-title ">
                     <h2>Why Choose <span>Slake?</span> </h2>
                     <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                     <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittem elit inuning ut sed sittem do eiusmod.</p>
                  </div>
               </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-4 col-12 ">
                    <div class="single-blog-1">
                        <img src="{{asset('public/asset/img/service/about-icon-11.png')}}" alt="section-icon">
                        <h2>Free Domain</h2>
                        <p>After you purchase a hosting plan, you need to set up it before you use it to your website.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-12 ">
                    <div class="single-blog-1">
                        <img src="{{asset('public/asset/img/service/service-icon-4.png')}}" alt="section-icon">
                        <h2>Control Cpanel</h2>
                        <p>After you purchase a hosting plan, you need to set up it before you use it to your website.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-12 ">
                    <div class="single-blog-1">
                        <img src="{{asset('public/asset/img/service/section-icon-3.png')}}" alt="section-icon">
                        <h2>24/7 Hour Support</h2>
                        <p>After you purchase a hosting plan, you need to set up it before you use it to your website.</p>
                    </div>
                </div>
            </div>
            <!-- BLOG-1  END-->
            <!--PRICING-TABLE -->
            <div class="homepage-2 pricing-table-area">
               <div class="row">
                  <div class="col-md-12">
                     <div class="section-title">
                        <h2><span>Slake</span> Give you Best Price </h2>
                        <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                        <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittemelit inuning ut sed sittem do eiusmod.</p>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-12">
                     <nav class="pricing-tab">
                        <span class="monthly_tab_title">
                        Monthly                 </span>
                        <span class="pricing-tab-switcher"></span>
                        <span class="annual_tab_title">
                        Annual                  </span>
                     </nav>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-4 col-md-12 col-xs-12">
                     <div class="single-pricing-table">
                        <h2>Personal</h2>
                        <img src="{{asset('public/asset/img/pricing-icon/pricing-icon.png')}}" alt="pricing-icon">
                        <div class="pricing-amount">
                           <div class="annual_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 00 </span>
                              <span class="subscription"> /Annual </span>
                           </div>
                           <div class="monthly_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 00 </span>
                              <span class="subscription"> /Monthly </span>
                           </div>
                        </div>
                        <div class="pricing-content">
                           <ul>
                              <li>10GB Space</li>
                              <li>1 Free Domain</li>
                              <li>300GB SSD Disk</li>
                              <li>Special Offers</li>
                              <li>Unlimited Support</li>
                           </ul>
                           <a class="pricing-btn blue-btn" href="#">Select Plan</a>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-12 col-xs-12">
                     <div class="single-pricing-table active">
                        <span class="table-highlight">Popular</span>
                        <h2>Business</h2>
                        <img src="{{asset('public/asset/img/pricing-icon/pricing-icon-3.png')}}" alt="pricing-icon">
                        <div class="pricing-amount">
                           <div class="annual_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 81 </span>
                              <span class="subscription"> /Annual </span>
                           </div>
                           <div class="monthly_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 09 </span>
                              <span class="subscription"> /Monthly </span>
                           </div>
                        </div>
                        <div class="pricing-content">
                           <ul>
                              <li>10GB Space</li>
                              <li>1 Free Domain</li>
                              <li>300GB SSD Disk</li>
                              <li>Special Offers</li>
                              <li>Unlimited Support</li>
                           </ul>
                           <a class="pricing-btn blue-btn" href="#">Select Plan</a>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-12 col-xs-12 ">
                     <div class="single-pricing-table">
                        <h2>Enterprice</h2>
                        <img src="{{asset('public/asset/img/pricing-icon/pricing-icon-4.png')}}" alt="pricing-icon">
                        <div class="pricing-amount">
                           <div class="annual_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 199 </span>
                              <span class="subscription"> /Annual </span>
                           </div>
                           <div class="monthly_price">
                              <sup><span class="currency">$</span></sup>
                              <span class="price"> 99 </span>
                              <span class="subscription"> /Monthly </span>
                           </div>
                        </div>
                        <div class="pricing-content">
                           <ul>
                              <li>10GB Space</li>
                              <li>1 Free Domain</li>
                              <li>300GB SSD Disk</li>
                              <li>Special Offers</li>
                              <li>Unlimited Support</li>
                           </ul>
                           <a class="pricing-btn blue-btn" href="#">Select Plan</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--PRICING-TABLE END -->
      <!-- BLOG-1 -->
      <section class="homepage-2 blog-2-area">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="section-title ">
                     <h2>Our Best Services</h2>
                     <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                     <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittemelit inuning ut sed sittem do eiusmod.</p>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-4 col-md-6 col-12">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon.png')}}" alt="section-icon">
                     <h2>Resellers Hosting</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i> </a>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-12 ">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon-2.png')}}" alt="section-icon">
                     <h2>Web Hosting</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i></a>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-12 ">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon-3.png')}}" alt="section-icon">
                     <h2>Cloud Hosting</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i></a>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-12 ">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon-4.png')}}" alt="section-icon">
                     <h2>Big Data Transfer</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i></a>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-12 ">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon-5.png')}}" alt="section-icon">
                     <h2>Domain Sale</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i></a>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-12 ">
                  <div class="single-blog-1">
                     <img src="{{asset('public/asset/img/service/service-icon-6.png')}}" alt="section-icon">
                     <h2>Shared Hosting</h2>
                     <p>Lorem ipsum dolor sittem ametam ngcing elit, per sed do eiusmoad tepor inunt ut sedig do eiusmod.</p>
                     <a href="#" class="read-more-btn">read more <i class="ti-arrow-right"></i></a>
                  </div>
               </div>
            </div>
            <div class="data-center-area">
               <div class="row">
                  <div class="col-md-12">
                     <div class="section-title ">
                        <h2>DataCenter Locations</h2>
                        <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                        <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittemelit inuning ut sed sittem do eiusmod.</p>
                     </div>
                  </div>
               </div>
               <div class="row">
                 <div class="col-md-4">
                   <div class="data-wedged">
                   <div class="data-single-wedged">
                     <h4>Head Office</h4>
                     <span>New York City</span>
                     <p>28 Green Tower, 1st Street Road, New York City, USA</p>
                     <div class="social-links">
                        <a href="#" target="_blank"><span class="ti-facebook"></span></a>
                        <a href="#" target="_blank"><span class="ti-twitter-alt"></span></a>
                        <a href="#" target="_blank"><span class="ti-pinterest"></span></a>
                        <a href="#" target="_blank"><span class="ti-google"></span></a>
                     </div>
                   </div>
                   <div class="data-single-wedged">
                     <h4>Branch Office</h4>
                     <span>Melbourne Victoria</span>
                     <p>08 Blue Tower, 3st Street Road, Melbourne, Australia</p>
                     <div class="social-links">
                        <a href="#" target="_blank"><span class="ti-facebook"></span></a>
                        <a href="#" target="_blank"><span class="ti-twitter-alt"></span></a>
                        <a href="#" target="_blank"><span class="ti-pinterest"></span></a>
                        <a href="#" target="_blank"><span class="ti-google"></span></a>
                     </div>
                   </div>
                   </div>
                 </div>
                 <div class="col-md-8">
               <div class="data-center-map">
                  <div class="the-map-image">
                     <img src="{{asset('public/asset/img/bg/map-bg.png')}}" alt="">
                  </div>
                  <div class="location-single" style="  top: 40px;right: px;bottom: px;left: 360px;">
                     <div class="info-window">
                        <h3>Beijing Office</h3>
                        <ul>
                           <li>
                              <i class="ti-headphone-alt"></i>
                              <a href="#">+0044 545 989 626</a>
                           </li>
                           <li>
                              <i class="ti-email"></i>
                              <a href="#">www.yourwebsite.com</a>
                           </li>
                           <li>
                              <i class="ti-location-pin"></i> 28 Green Tower, 1st Street, New York City, USA
                           </li>
                        </ul>
                     </div>
                     <div class="map-icon wow zoomIn" data-wow-duration=".6s" data-wow-delay="1s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 1s;">
                        <img src="{{asset('public/asset/img/icons/map-pointer.png')}}" alt="">
                     </div>
                  </div>
                  <div class="location-single" style="  top: -70px;right: px;bottom: px;left: 120px;">
                     <div class="info-window">
                        <h3>Paris Office</h3>
                        <ul>
                           <li>
                              <i class="ti-headphone-alt"></i>
                              <a href="#">+0044 545 989 626</a>
                           </li>
                           <li>
                              <i class="ti-email"></i>
                              <a href="#">www.yourwebsite.com</a>
                           </li>
                           <li>
                              <i class="ti-location-pin"></i> 28 Green Tower, 1st Street, New York City, USA
                           </li>
                        </ul>
                     </div>
                     <div class="map-icon wow zoomIn" data-wow-duration=".6s" data-wow-delay="1.2s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 1.2s;">
                        <img src="{{asset('public/asset/img/icons/map-pointer.png')}}" alt="">
                     </div>
                  </div>
                  <div class="location-single" style="  top: -90px;right: px;bottom: px;left: 470px;">
                     <div class="info-window">
                        <h3>Moscow Office</h3>
                        <ul>
                           <li>
                              <i class="ti-headphone-alt"></i>
                              <a href="#">+0044 545 989 626</a>
                           </li>
                           <li>
                              <i class="ti-email"></i>
                              <a href="#">www.yourwebsite.com</a>
                           </li>
                           <li>
                              <i class="ti-location-pin"></i> 28 Green Tower, 1st Street, New York City, USA
                           </li>
                        </ul>
                     </div>
                     <div class="map-icon wow zoomIn" data-wow-duration=".6s" data-wow-delay="1.4s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 1.4s;">
                        <img src="{{asset('public/asset/img/icons/map-pointer.png')}}" alt="">
                     </div>
                  </div>
                  </div>
               </div>
                 </div>
               </div>
            </div>
         </div>
      </section>
      <!-- BLOG-1  END-->
      <!--REGISTER-AREA -->
      <section class="register-area">
         <div class="clouds">
            <img src="{{asset('public/asset/img/cloud/cloud-6.png')}}" alt="cloud" class="cloud1">
            <img src="{{asset('public/asset/img/cloud/cloud-2.png')}}" alt="cloud" class="cloud3">
            <img src="{{asset('public/asset/img/cloud/cloud-3.png')}}" alt="cloud" class="cloud4">
            <img src="{{asset('public/asset/img/cloud/cloud-4.png')}}" alt="cloud" class="cloud5">
            <img src="{{asset('public/asset/img/cloud/cloud-5.png')}}" alt="cloud" class="cloud2">
            <img src="{{asset('public/asset/img/cloud/cloud-6.png')}}" alt="cloud" class="cloud6">
         </div>
         <div class="container">
            <div class="row">
               <div class="col-lg-12 text-center">
                  <div class="register-heading">
                     <span>2500+ People trust Slake</span>
                     <h2>Ready to work with Slake ?<br> Register Todaty.</h2>
                  </div>
                  <div class="register-btn">
                     <a class="pricing-btn blue-btn homepage-one-all-features-btn register-btn" href="#">Get Started Now</a>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--REGISTER-AREA  END-->
     <section class="power-area">
     <div class="power-area-side-shape">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-xs-12">
                        <div class="power-left">
                            <div class="clouds">
                                <img src="{{asset('public/asset/img/cloud/cloud-1-2.png')}}" alt="cloud" class="cloud1">
                                <img src="{{asset('public/asset/img/cloud/cloud-2-2.png')}}" alt="cloud" class="cloud3">
                                <img src="{{asset('public/asset/img/cloud/cloud-3-2.png')}}" alt="cloud" class="cloud4">
                                <img src="{{asset('public/asset/img/cloud/cloud-4-2.png')}}" alt="cloud" class="cloud6">
                            </div>
                            <img src="{{asset('public/asset/img/feature/feature-2-2.png')}}" alt="image">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-xs-12 pr-0">
                        <div class="power-right">
                          <h4>#Slake Features</4>
                            <h2>Slake has most powerful <br> hosting service ever. </h2>
                            <p>Every website hosted by Slake Host is given by free fully SSL Protect your website visitors with one click Illustration. Lorem ipsum dolor sit amet, consectetur adipisicing elit</p>
                            <p>99.98 server  uptime with better cloud hosting adipisicing elit, sed do eiumod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation </p>
      
                            <a class="pricing-btn blue-btn" href="#">Get Started <i class="ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="power-area-2">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-xs-12 order-md-last order-lg-first pr-0">
                            <div class="power-right">
                            <h4> #Slake Features</4>
                                <h2>Slake has most powerful <br> hosting service ever. </h2>
                                <p>Every website hosted by Slake Host is given by free fully SSL Protect your website visitors with one click Illustration. Lorem ipsum dolor sit amet, consectetur adipisicing elit</p>
                                 <p>99.98 server  uptime with better cloud hosting adipisicing elit, sed do eiumod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation </p>
                                <a class="pricing-btn blue-btn" href="#">Get Started <i class="ti-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-xs-12 order-md-first order-lg-last text-right">
                            <div class="power-left">
                            <div class="clouds">
                                <img src="{{asset('public/asset/img/cloud/cloud-1-2.png')}}" alt="cloud" class="cloud1">
                                <img src="{{asset('public/asset/img/cloud/cloud-2-2.png')}}" alt="cloud" class="cloud3">
                                <img src="{{asset('public/asset/img/cloud/cloud-3-2.png')}}" alt="cloud" class="cloud4">
                                <img src="{{asset('public/asset/img/cloud/cloud-4-2.png')}}" alt="cloud" class="cloud6">
                            </div>
                                <img src="{{asset('public/asset/img/feature/feature-1-2.png')}}" alt="image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

    
      <!--TESTIMONIAL-AREA -->
      <section class="testimonial-area">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="section-title">
                     <h2>Which People Love <span>Slake</span> </h2>
                     <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                     <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittemelit inuning ut sed sittem do eiusmod.</p>
                  </div>
               </div>
            </div>
            <div class="testimonial-carousel">
               <div class="single-item ">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-1.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Dawny Jr.</h4>
                                <p>Chief Marketing Office</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
               <div class="single-item wow ">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-2.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Jonathon Best</h4>
                                <p>Support Enginner</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
               <div class="single-item">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-1.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Dawny Jr.</h4>
                                <p>Chief Marketing Office</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
               <div class="single-item ">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-2.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Jonathon Best</h4>
                                <p>Support Enginner</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
               <div class="single-item ">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-1.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Dawny Jr.</h4>
                                <p>Chief Marketing Office</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
               <div class="single-item ">
                <div class="item-inner">
                    <img src="{{asset('public/asset/img/icons/quote-shape.png')}}" alt="testimonial quote" class="quote-img">
                    <p class="review">Slake is a top leading most popular portfolio site for growing lalented designer orem ipsum dolor sit amet, consectetur dcng aelit, sed do eiusmod tempor incididunt labore design.</p>
                    <div class="author-meta clearfix">
                        <div class="author-left">
                            <img src="{{asset('public/asset/img/testimonial/person-2.png')}}" alt="Dawny Jr.">
                            <div class="author-info">
                                <h4>Jonathon Best</h4>
                                <p>Support Enginner</p>
                            </div>
                        </div>
                        <div class="author-right">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>                        
                            <i class="fa fa-star"></i>                        
                        </div>
                    </div>
                </div>
               </div>
            </div>
            <div class="slider-btns">
               <button class="testi-nav-left"><span class="ti-angle-left"></span></button>
               <button class="testi-nav-right"><span class="ti-angle-right"></span></button>
            </div>
         </div>
      </section>
      <!--TESTIMONIAL-AREA  END-->
      <!--CTA AREA -->
      <section class="blog-section-area">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="section-title">
                     <h2>Popular Blog Post</h2>
                     <img src="{{asset('public/asset/img/section-shape.png')}}" alt="section-shape">
                     <p>Lorem ipsum dolor sittem ametamngcing elit, per sed do eiusmoad teimpor sittemelit inuning ut sed sittem do eiusmod.</p>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-4 col-md-12 col-12">
                  <div class="single-blog">
                     <a href="#" class="blog-intro">Technology</a>
                     <div class="single-blog-image">
                        <a href="#">
                        <img src="{{asset('public/asset/img/blog/home-page-blog-1.png')}}" alt="blog-img">
                        </a>
                     </div>
                     <div class="blog-box-content">
                        <ul class="post-meta">
                           <li>
                              <span class="meta-wrap author-meta">
                              By:
                              <a href="#">
                              Jhony Deep </a>
                              </span>
                           </li>
                           <li>
                              <span class="meta-wrap">
                              <a href="#"> Sep. 02, 2019 </a>
                              </span>
                           </li>
                        </ul>
                        <a href="#">
                           <h3>Best Shared Hosting Provider in the World</h3>
                        </a>
                        <div class="post-permalink">
                           <a href="#">Read more<i class="ti-arrow-right"></i></a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-12 col-12">
                  <div class="single-blog">
                     <a href="#" class="blog-intro">Technology, HOSTING</a>
                     <div class="single-blog-image">
                        <a href="#">
                        <img src="{{asset('public/asset/img/blog/home-page-blog-2.png')}}" alt="blog-img">
                        </a>
                     </div>
                     <div class="blog-box-content">
                        <ul class="post-meta">
                           <li>
                              <span class="meta-wrap author-meta">
                              By:
                              <a href="#">
                              Jhony Deep </a>
                              </span>
                           </li>
                           <li>
                              <span class="meta-wrap">
                              <a href="#"> Sep. 02, 2019 </a>
                              </span>
                           </li>
                        </ul>
                        <a href="#">
                           <h3>Best Shared Hosting Provider in the World</h3>
                        </a>
                        <div class="post-permalink">
                           <a href="#">Read more<i class="ti-arrow-right"></i></a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-12 col-12">
                  <div class="single-blog">
                     <a href="#" class="blog-intro">Technology</a>
                     <div class="single-blog-image">
                        <a href="#">
                        <img src="{{asset('public/asset/img/blog/home-page-blog-3.png')}}" alt="blog-img">
                        </a>
                     </div>
                     <div class="blog-box-content">
                        <ul class="post-meta">
                           <li>
                              <span class="meta-wrap author-meta">
                              By:
                              <a href="#">
                              Jhony Deep </a>
                              </span>
                           </li>
                           <li>
                              <span class="meta-wrap">
                              <a href="#"> Sep. 02, 2019 </a>
                              </span>
                           </li>
                        </ul>
                        <a href="#">
                           <h3>Best Shared Hosting Provider in the World</h3>
                        </a>
                        <div class="post-permalink">
                           <a href="#">Read more<i class="ti-arrow-right"></i></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--CTA AREA  END-->




<script>
document.querySelector('input[name="domain"]').addEventListener('input', function (e) {
    this.value = this.value.replace(/\./g, '');
});
</script>
</x-frontendlayout>