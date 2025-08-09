@extends('blog.recource.master')

@section('content')
    
<!-- about breadcrumb -->
<section class="w3l-about-breadcrumb text-left">
  <div class="breadcrumb-bg breadcrumb-bg-about py-sm-5 py-4">
    <div class="container py-2">
      <h2 class="title text-center">Wellcome</h2>
      <ul class="breadcrumbs-custom-path mt-2">
        <li></li>
        <li></li>
      </ul>
    </div>
  </div>
</section>
<!-- //about breadcrumb -->

  <!--/grids-->
  <br><br><br><br><br>
@foreach ($post as $post_data)
 <div class="container">
  <section class="w3l-grids-3 py-3">
    @foreach ($user as $user_data)
        @if ($post_data->user_id == $user_data->id)
      <div class="row">
        <div class="col-lg-1">
          <div class="container">
            <img src="{{asset('uploads/profiles/'.$user_data->image)}}"  class="rounded-circle "  width="50" height="50" />
          </div>
        </div>
        <div class="col-lg-5">
            <span class="navbar-brand mb-0 h1">{{$user_data->name}}</span>
        </div>
      </div>          
      @else
         
      @endif
      @endforeach
      <hr>
      <div class="row text-center">
        <div class="col-lg-12  ">
          <a href="/view/{{$post_data->id}}">
            <img href="" src="{{asset('uploads/posts/'.$post_data->image)}}" width="500px" height="500px" class="img-curve img-fluid" alt="img" />
          </a>
        </div>
      </div><br>
      <div class="row text-center">
        <div class="col-lg-4">
          <p>Like: </p> 
        </div>
        <div class="col-lg-4">
          
        </div>
        <div class="col-lg-4">
          @if ($post_data->user_id == $user_data->id)
          <p>views: {{session('views')  ?? ''}}</p>
          @endif
        </div>
      </div><hr>
      <div class="row text-center">
        <div class="col-lg-4">
          <form action="/like/{{$post_data->id}}" method="POST">
            @csrf
            <input type="hidden" name="like" value="like">
            <button type="submit" style=" border: none; background: none;">Like</button>
          </form>
        </div>
        <div class="col-lg-4">
          <form action="/like/{{$post_data->id}}" method="POST">
            @csrf
            <input type="hidden" name="like" value="dislike">
            <button type="submit" style=" border: none; background: none;">DisLike</button>
          </form>
        </div>
        <div class="col-lg-4">
          <a href="" style=" border: none; background: none;" >  Comments  </a>
        </div>
        
      </div>         
      
      <hr>
    
  </section>
 </div><br>
@endforeach

  <!--//grids-->
  <!--/services-->
  <section class="w3l-services1">
    <div id="content-with-photo4-block" class="py-5">
      <div class="container py-md-5">
        <div class="cwp4-two row">
          <div class="cwp4-image col-lg-6 pr-lg-5 mb-lg-0 mb-5">
            <img src="assets/images/ab4.jpg" class="img-fluid" alt="" />
          </div>
          <div class="cwp4-text col-lg-6">
            <h6 class="sub-title">what We Do</h6>
            <h3 class="hny-title">What We Offer for You</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicingelit, sed do eiusmod tempor incididunt ut labore et
              dolore magna aliqua.
            </p>

            <ul class="cont-4">
              <li><span class="fa fa-check"></span> Weed Control</li>
              <li><span class="fa fa-check"></span> Pest Control</li>
              <li><span class="fa fa-check"></span> Grass Seeding</li>
              <li><span class="fa fa-check"></span> Industry Oriented</li>
              <li><span class="fa fa-check"></span> Fresh Milk products</li>

            </ul>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!--//services-->
  <!--/grids-->
  <section class="w3l-grids-3 py-5" id="flipbg">
    <div class="container py-md-5">
      <div class="w3flip-content">
        <div class="row">
          <div class="col-md-6 bg-left px-lg-0">
            <div class="bg-left-img position-relative">
              <img src="assets/images/ab1.jpg" class="img-fluid" alt="">
              <h4 class="tex1-p">Before</h4>
            </div>

          </div>
          <div class="col-md-6 mt-md-0 mt-4 bg-right px-lg-0">
            <div class="bg-right-img position-relative">
              <img src="assets/images/ab2.jpg" class="img-fluid" alt="">
              <h4 class="tex1-p">After</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--//grids-->
  <!--/grids2-->
  <section class="w3l-how-grids-3 py-5" id="how">
    <div class="container py-md-5">
      <div class="w3l-header mb-md-5 mb-4">
        <h6 class="sub-title">Healthy food</h6>
        <h3 class="hny-title">We Provide
          High-Quality <br> Organic Products</h3>
        <p class="">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
      </div>
      <div class="row bottom-ab-grids align-items-center">
        <div class="col-lg-4 bottom-ab-left">
          <div class="grdhny-info">
            <img src="assets/images/g1.jpg" class="img-curve img-fluid" alt="" />
            <h4><a href="#" class="hnys-title">Industry Oriented</a></h4>
            <p class="mt-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur hic odio voluptatem
              tenetur consequatur.</p>
          </div>
        </div>
        <div class="col-lg-4 bottom-ab-right my-lg-0 my-5">
          <div class="grdhny-info">
            <img src="assets/images/g2.jpg" class="img-curve img-fluid" alt="" />
            <h4><a href="#" class="hnys-title">Fresh Vegetables</a></h4>
            <p class="mt-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur hic odio voluptatem
              tenetur consequatur.</p>
          </div>
        </div>
        <div class="col-lg-4 bottom-ab-right">
          <div class="grdhny-info">
            <img src="assets/images/g3.jpg" class="img-curve img-fluid" alt="" />
            <h4><a href="#" class="hnys-title">Fresh Milk</a></h4>
            <p class="mt-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur hic odio voluptatem
              tenetur consequatur.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--//grids2-->
  <!-- stats -->
  <section class="w3l-stats py-5" id="stats">
    <div class="gallery-inner container py-lg-0 py-3">
      <div class="row stats-con pb-lg-3">
        <div class="col-lg-3 col-6 stats_info counter_grid">
          <p class="counter">730</p>
          <h4>Custom Products</h4>
        </div>
        <div class="col-lg-3 col-6 stats_info counter_grid1">
          <p class="counter">680</p>
          <h4>Our Farms</h4>
        </div>
        <div class="col-lg-3 col-6 stats_info counter_grid mt-lg-0 mt-5">
          <p class="counter">812</p>
          <h4>Happy Customers</h4>
        </div>
        <div class="col-lg-3 col-6 stats_info counter_grid2 mt-lg-0 mt-5">
          <p class="counter">990</p>
          <h4>Awards</h4>
        </div>
      </div>
    </div>
  </section>
  <!-- //stats -->
  <!--/w3l-bottom-->
  <section class="w3l-bottom py-5">
    <div class="container py-md-4 py-3 text-center">
      <div class="row my-lg-4 mt-4">
        <div class="col-lg-9 col-md-10 ml-auto">
          <div class="subscribe ml-auto">
            <div class="header-section text-left">
              <h3 class="hny-title two">Get Update From
                Anywhere</h3>
              <h4 class="my-2"> Don't Miss Out On The Good News!</h4>
            </div>
            <form action="#" method="post" class="subscribe-wthree pt-lg-3 mt-4">
              <div class="flex-wrap subscribe-wthree-field">
                <input class="form-control" type="email" placeholder="Enter your email..." name="email" required="">
                <button class="btn btn-style btn-primary" type="submit">Subscribe</button>
              </div>
              <p class="mt-3">By Subscribing this form, you agree to the <a href="#">privacy policy</a> and <a
                  href="#">terms of use</a></p>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>
  <!--//w3l-bottom-->
  <!-- testimonials -->
  <section class="w3l-clients" id="clients">
    <!-- /grids -->
    <div class="cusrtomer-layout py-5">
      <div class="container py-lg-4 py-md-3 pb-lg-0">
        <div class="heading text-center mx-auto">
          <h6 class="sub-title text-center">Here’s what they have to say</h6>
          <h3 class="hny-title mb-md-5 mb-4">our clients do the talking</h3>
        </div>
        <!-- /grids -->
        <div class="testimonial-width mt-5">
          <div id="owl-demo1" class="owl-two owl-carousel owl-theme">
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c1.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Rohit Paul</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c2.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Shveta</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c3.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Roy Linderson</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c4.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Mike Thyson</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c1.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Rohit Paul</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="item">
              <div class="testimonial-content">
                <div class="testimonial">
                  <blockquote>
                    <span class="fa fa-quote-left" aria-hidden="true"></span>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae integer sit amet .
                  </blockquote>
                  <div class="testi-des">
                    <div class="test-img"><img src="assets/images/c2.jpg" class="img-fluid" alt="client-img">
                    </div>
                    <div class="peopl align-self">
                      <h3>Shveta</h3>
                      <p class="indentity">Example City</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
      <!-- /grids -->
    </div>
    <!-- //grids -->
  </section>
  <!-- //testimonials -->
@endsection

  
  