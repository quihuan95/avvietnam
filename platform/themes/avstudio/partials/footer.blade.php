<?php //echo $_SERVER['REQUEST_URI']; ?>

<section id="footer" class="footer<?php echo (($_SERVER['REQUEST_URI'] == '/category.php') || ($_SERVER['REQUEST_URI'] == '/detail.php'))?'-category':''; ?>">
	<style>
		#social_icon li{
			margin-right: 5px;
		}
		#social_icon a{
			border: 1px solid #292828;
			background: transparent;
			width: 45px;
			height: 45px;
			display: table-cell;
			text-align: center;
			vertical-align: middle;
			transform: skew(-15deg) rotate(10deg);
			-webkit-transform: skew(-15deg) rotate(10deg);
			-moz-transform: skew(-15deg) rotate(10deg);
		}

		#social_icon a:hover{
			background: #efc40d;
			border: none;
		}

		#social_icon a:hover .fa{
			color: #000;

		}

		#social_icon a .fa{
		transform: skew(15deg) rotate(-10deg);
		-webkit-transform: skew(15deg) rotate(-10deg);
		-moz-transform: skew(15deg) rotate(-10deg);
		padding: 3% 2%;
}
		#social_icon .fa{
			font-size: 1.4em;

		}
		.list-icon-right{
			float: right;
		}
	</style>


			<div id="bottom-container">

					<div class="container footer">
					<div id="social_icon">
						<div class="row">
							<div class="col-md-6">
							<ul class="list-inline list-icon-left">

								<li><a href><i class="fa fa-instagram"></i></a></li>
								<li><a href><i class="fa fa-facebook"></i></a></li>
								<li><a href><i class="fa fa-skype"></i></a></li>
								<li><a href><i class="fa fa-youtube"></i></a></li>
								<li><a href><i class="fa fa-vimeo"></i></a></li>
							</ul>
							</div>
							<div class="col-md-6">
							<ul class="list-inline list-icon-right">
							<li><a href><i class="fa fa-globe"></i></a></li>
							<li><a href><i class="fa fa-mobile"></i></a></li>
							<li><a href><i class="fa fa-twitter"></i></a></li>
							<li><a href><i class="fa fa-phone"></i></a></li>
							<li><a href><i class="fa fa-weixin" aria-hidden="true"></i></a></li>

							</ul>
							</div>
						</div><!-- .row -->
					</div>

						<div class="row">
							  <div class="col-md-2 text-center">
                        <img width="250" src="/public/img/logo-av.png" class="logo-footer" alt="AV Logo" title="AV">

                        <p></p>
                    </div>
                <div class="col-md-10">


                    <div class="col-md-4 col-xs-12 office">
                        <ul>
	                        <li id="title1"></li>
							<li class="at1"><i class="icon-location"></i> <span>{{ theme_option('address1') }}</span></li>

                           <li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline1') }}</span> </li>

                           <!-- <li class="at1"><i class="fa fa-phone iconvne" aria-hidden="true"></i> Mobile and Whatapps: +84.98.98.98.198 ( Mr Jackie Han)</li>-->

                           <li class="at1"><i class="icon-email"></i> <span>info@avvietnam.com</span></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-xs-12 office">
                        <ul>
                            <li id="title2"></li>
							<li class="at1"><i class="icon-location"></i><span>{{ theme_option('address2') }}</span></li>

                           <li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline2') }}</span></li>

                           <!-- <li class="at1"><i class="fa fa-phone iconvne" aria-hidden="true"></i> Mobile and Whatapps: +84.913.929.182 (Mr. Thai Son)</li>-->

                           <li class="at1"><i class="icon-email"></i> <span>info@avvietnam.com</span></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-xs-12 office">
                        <ul>
                              <li id="title3"></li>
							<li class="at1"><i class="icon-location"></i> <span>{{ theme_option('address3') }}</span></li>

                        <li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline3') }}</span></li>

                          <!--  <li class="at1"><i class="fa fa-phone iconvne" aria-hidden="true"></i>  Mobile and Whatapps: +84.98.98.98.198 ( Mr Jackie Han)</li>-->

                           <li class="at1"><i class="icon-email"></i> <span>www.avvietnam.com</span></li>                        </ul>
                    </div>
                </div>
						</div><!-- .row -->



            </div>


			</div>
	  	</section>

<div id="av-object-footer">
		  	<div id="av-object-first-footer">
			  	<img style="position: relative; left: -80px" src="/public/img/PNG/loasub.png" alt="loa-line-array" width="300">

		  	</div>
		  	<div id="av-object-last-footer">
			  	<img style="position: relative; left: -8px" src="/public/img/PNG/loasub.png" alt="loa-line-array" width="300" >

		  	</div>
		</div>

		  	</div>

	  </div>


      <div class="sidenav">
         <ul>
            <li>
                <a target="_blank" href="https://www.facebook.com/avvietnam198"><i class="fa ticon-facebook"></i><span class="fb">Facebook</span></a>
            </li>
            <li class="cart">
                <a target="_blank" href="viber://chat?number=%2B84989898198"><i class="fa ticon-youtube"></i><span class="yt">Viber</span></a>
            </li>
            <li class="phone-mobile"> <a href="tel:+84989898198" rel="nofollow" class="button"><span class="phone_animation animation-shadow"> <i class="icon-phone-w" aria-hidden="true"></i> </span> <span class="btn_phone_txt">Gọi điện</span> </a></li>
            <li><a href="https://zalo.me/0989898198" rel="nofollow" target="_blank"><i class="ticon-zalo-circle2"></i><span class="zl">Zalo</span></a></li>
            <li><a href="https://api.whatsapp.com/send?phone=84989898198" rel="nofollow" target="_blank"><i class="ticon-messenger"></i><span class="ms">Whatsapp</span></a></li>
         </ul>
      </div>
    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js?v=1.1" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <script src="/public/js/custom.js?v={{ time() }}"></script>

    {!! Theme::footer() !!}


@if (session()->has('success_msg'))
    <script type="text/javascript">
        swal('{{ __('Success') }}', "{{ session('success_msg', '') }}", 'success');
    </script>
@endif

@if (session()->has('error_msg'))
    <script type="text/javascript">
        swal('{{ __('Success') }}', "{{ session('error_msg', '') }}", 'error');
    </script>
@endif
	 <!--<script src="https://1team1goal.eventcrew.asia/supportboard/js/init.js?v=1.5.4?lang=en"></script>-->

  </body>
</html>
