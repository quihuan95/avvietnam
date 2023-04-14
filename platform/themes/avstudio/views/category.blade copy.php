<section id="main-equipment">
<div class="container mt60">
		<div class="row">
			<div class="col-md-10 col-md-offset-1">
				<section id="av-category" class="av-container av-category">
				<h1 class="av-title"><span>Pro</span> sound</h1>
				<p class="av-description">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				<div id="av-category-info">
					<div id="av-category-slider">
					
			  <div id="av-category-horizontal-slider" class="owl-carousel owl-theme">
			  		<div class="item">
				  	<img src="/public/img/PNG/Line%20Array%20JBL.png" alt="Line Array JBL">			  			<span>Line Array JBL</span>
				  	</div>
			  		<div class="item">
			  		<img src="public/img/PNG/Mixer.png" alt="Mixer" />
			  		<span>Mixer</span>
			  		</div>
			  		<div class="item">
			  		<img src="public/img/PNG/sub.png" alt="sub"  />
			  		<span>Sub</span>
			  		</div>
			  		<div class="item">
			  		<img src="public/img/PNG/d9db11953a2d185d37246bb1f500c957.png" alt="d9db11953a2d185d37246bb1f500c957" />
			  		<span>Tai nghe</span>
			  		</div>
			  		<div class="item">
				  		<img src="public/img/PNG/Microphone.png" alt="Microphone" />
				  		<span>Microphone</span></div>
   
				</div>
			  	
						
					</div>
					<div id="av-category-listing">
						<div class="col-md-10 col-md-offset-1">
							<div class="row">
								<div class="col-md-6">
									<ul>
										<li><a href="/detail.php">Line Array</a></li>
										<li><a href="/detail.php">Mixer</a></li>
										<li><a href="/detail.php">Microphones</a></li>
										<li><a href="/detail.php">Headphone</a></li>
										<li><a href="/detail.php">Introduction text</a></li>
									</ul>
								</div>	
								<div class="col-md-6">
									<ul>
										<li><a href="/detail.php">Line Array</a></li>
										<li><a href="/detail.php">Mixer</a></li>
										<li><a href="/detail.php">Microphones</a></li>
										<li><a href="/detail.php">Headphone</a></li>
										<li><a href="/detail.php">Introduction text</a></li>
									</ul>
								</div>							
							</div><!-- .row -->
							
							
						</div>
					</div>
				</div>	
			</section>
			</div>
		
			
		</div><!-- .row -->
		
		</div><!-- .container -->
		
	
</section><!-- #main -->

<section id="av-our-clients-horizontal2" class="av-container">
			  	<div class="container">
			  		<div class="row">
			  			<div id="our-clients-horizontal-slider2" class="owl-carousel owl-theme">
			  		<div class="item">
				  		<img src="/public/img/audio/logo1.png" alt="logo-ey">			  		
				  	</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-02.png" alt="logo-coty" >
			  		</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-03.png" alt="logo-viettel">
			  		</div>
			  		<div class="item">
			  		<img src="/public/img/audio/logo-04.png" alt="logo-viags">
			  		</div>
			  		<div class="item">
				  		<img src="/public/img/audio/logo-05.png" alt="logo-phuonglinh">
				  	</div>
				  	<div class="item">
				  		<img src="/public/img/audio/logo-06.png" alt="logo-phuonglinh">
				  	</div>
				  	<div class="item">
				  		<img src="/public/img/audio/logo-07.png" alt="logo-phuonglinh">
				  	</div>
   
				</div>
			  		</div><!-- .row -->
			  	</div><!-- .container -->
			 	
		  	</section>

<script>
		//var that = $(this);
		$(document).ready(function(){
			$("#av-category-horizontal-slider .item").hover(function(){
				
				$(this).children("a").children('.title').slideDown();
				//$(this).children("a").children('.title').show("slide", { direction: "left" }, 1000);
			}, function(){
			//$(this).closest(".col-md-3").children(".live-border").remove();
				$(this).children("a").children('.title').slideUp();
				//	$(this).children("a").children('.title').hide("slide", { direction: "left" }, 1000);
			});
			
			$("#av-category-horizontal-slider .item").each(function(){
				$(this).hover(function(){
					$(this).liveBorder({
            top: true, 
            right: true, 
            bottom: true, 
            left: true
					});
				//$(this).closest(".col-md-3").parent().css('margin-bottom','-1px');
				}, function(){
				$(this).appendTo($(this).closest(".owl-item"));
				 $(this).parent().find(".live-border").remove();
				//$(this).closest(".col-md-3").parent().css('margin-bottom','0px');
				//$(this).closest(".col-md-3").parent().next().css('margin-top','30px');
		
					
				});
		

			});
		});
			
	 let htmlAVServiceLeft = getLightHtmlByPosition('light-type-1-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-1-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object-last").html(htmlAVServiceRight);
			
	</script>

