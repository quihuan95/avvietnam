<?php //echo $_SERVER['REQUEST_URI']; ?>

<section id="footer"
	class="footer<?php echo (($_SERVER['REQUEST_URI'] == '/category.php') || ($_SERVER['REQUEST_URI'] == '/detail.php'))?'-category':''; ?>">
	<style>
		@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');

		#social_icon {
			margin-top: 50px;
		}

		#social_icon li {
			margin-right: 5px;
		}

		#social_icon a {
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

		#social_icon a:hover {
			background: #efc40d;
			border: none;
		}

		#social_icon a:hover .fa {
			color: #000;

		}

		#social_icon a .fa {
			transform: skew(15deg) rotate(-10deg);
			-webkit-transform: skew(15deg) rotate(-10deg);
			-moz-transform: skew(15deg) rotate(-10deg);
			padding: 3% 2%;
		}

		#social_icon .fa {
			font-size: 1.4em;

		}

		.list-icon-right {
			float: right;
		}

		.text-center-footer {
			font-family: 'Bebas Neue', cursive;
			font-size: 2em;
		}

		.hotline a.whatsapp,
		.hotline a.messenger,
		.hotline a.phone {
			position: fixed;
			right: 20px;
			color: white;
			border: none;
			border-radius: 50%;
			font-size: 18px;
			cursor: pointer;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
			z-index: 1000;
			transition: all 0.3s ease;
			background: #000;
			padding: 8px;
		}

		.hotline a:hover {
			box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
			transform: translateY(-2px);
		}

		.hotline a.whatsapp {
			bottom: 80px;
		}

		.hotline a.messenger {
			bottom: 140px;
		}

		.hotline a.phone {
			bottom: 200px;
		}

		/* ===== Google Translate Widget ===== */
		.av-translate-wrapper {
			position: fixed;
			bottom: 20px;
			left: 20px;
			z-index: 99999;
			display: flex;
			align-items: center;
			gap: 6px;
		}

		.av-translate-btn {
			display: flex;
			align-items: center;
			gap: 6px;
			background: #111;
			border: 1.5px solid #efc40d;
			border-radius: 30px;
			padding: 7px 14px;
			cursor: pointer;
			color: #efc40d;
			font-size: 13px;
			font-weight: 600;
			letter-spacing: 0.5px;
			box-shadow: 0 4px 14px rgba(0,0,0,0.45);
			transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
			user-select: none;
		}

		.av-translate-btn:hover {
			background: #efc40d;
			color: #111;
			box-shadow: 0 6px 20px rgba(239,196,13,0.35);
			transform: translateY(-2px);
		}

		.av-translate-btn .av-flag {
			font-size: 18px;
			line-height: 1;
		}

		.av-translate-btn .av-lang-label {
			font-family: 'Gilroy', sans-serif;
		}

		/* Ẩn banner/iframe mặc định của Google Translate */
		.goog-te-banner-frame,
		#goog-gt-tt,
		.goog-te-balloon-frame,
		.goog-tooltip,
		.goog-tooltip:hover {
			display: none !important;
		}

		.goog-text-highlight {
			background: none !important;
			box-shadow: none !important;
		}

		body {
			top: 0 !important;
		}

		/* Ẩn phần tử ẩn của Google Translate */
		#google_translate_element {
			display: none !important;
		}
	</style>


	<div id="bottom-container">

		<div class="av-container footer">
			<div id="social_icon">
				<div class="row">
					<div class="col-md-4">
						<ul class="list-inline list-icon-left">

							<li><a href><i class="fa fa-instagram"></i></a></li>
							<li><a target="_blank" href="https://www.facebook.com/avvietnam198"><i
										class="fa fa-facebook"></i></a></li>
							<li><a href><i class="fa fa-skype"></i></a></li>
							<li><a target="_blank" href="https://www.youtube.com/@AVVietnam-gz2kh"><i
										class="fa fa-youtube"></i></a></li>
							<li><a href><i class="fa fa-vimeo"></i></a></li>
						</ul>
					</div>
					<div class="col-md-4 text-center">
						<span class="strong text-center-footer">
							QUALITY MAKES REPUTATION
						</span>
					</div>
					<div class="col-md-4">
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
					<img width="150" src="/img/logo-av.png" class="logo-footer" alt="AV Logo" title="AV">

					<p></p>
				</div>
				<div class="col-md-10">


					<div class="col-md-4 col-xs-12 office">
						<ul>
							<li id="title1"></li>
							<li class="at1"><i class="icon-location"></i> <span>{{ theme_option('address1') }}</span>
							</li>

							<li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline1') }}</span>
							</li>

							{{-- <li class="at1"><i class="icon-email"></i> <span>info@hoabinh-group.com</span></li>
							--}}

						</ul>
					</div>

					<div class="col-md-4 col-xs-12 office">
						<ul>
							<li id="title2"></li>
							<li class="at1"><i class="icon-location"></i><span>{{ theme_option('address2') }}</span>
							</li>

							<li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline2') }}</span></li>

							<!-- <li class="at1"><i class="fa fa-phone iconvne" aria-hidden="true"></i> Mobile and Whatapps: +84.913.929.182 (Mr. Thai Son)</li>-->

							{{-- <li class="at1"><i class="icon-email"></i> <span>info@hoabinh-group.com</span></li>
							--}}
						</ul>
					</div>

					<div class="col-md-4 col-xs-12 office">
						<ul>
							<li id="title3"></li>
							<li class="at1"><i class="icon-location"></i> <span>{{ theme_option('address3') }}</span>
							</li>

							<li class="at1"><i class="icon-mobile"></i> <span>{{ theme_option('hotline3') }}</span></li>

							<!--  <li class="at1"><i class="fa fa-phone iconvne" aria-hidden="true"></i>  Mobile and Whatapps: +84.98.98.98.198 ( Mr Jackie Han)</li>-->

							{{-- <li class="at1"><i class="icon-email"></i> <span>info@hoabinh-group.com</span></li>
							--}}
						</ul>
					</div>


				</div>
			</div><!-- .row -->
			<hr />
			<div class="row" style="text-align: center">
				<li class="at1" style="font-size: 16px; font-weight: bold; padding-bottom: 20px; color: #efc40d">
					<strong> WhatsApp/viber/zalo/wechat/ (+84) 974 427 088
					</strong> <strong>| <span>Email: tracy@avvietnam.com </span> </strong>
				</li>
			</div>



		</div>


	</div>
</section>

<div id="av-object-footer">
	<div id="av-object-first-footer">
		<img style="position: relative; left: -80px" src="/img/PNG/loasub.png" alt="loa-line-array" width="300">

	</div>
	<div id="av-object-last-footer">
		<img style="position: relative; left: -8px" src="/img/PNG/loasub.png" alt="loa-line-array" width="300">

	</div>
</div>

</div>

</div>


<!-- Bootstrap core JavaScript
    ================================================== -->
<!-- Placed at the end of the document so the pages load faster -->

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js?v=1.1"
	integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous">
</script>
<script src="https://cdn.avvietnam.com/js/custom.js?v={{ time() }}"></script>

<!-- Google Translate Element (ẩn) -->
<div id="google_translate_element"></div>

<!-- Nút chuyển ngôn ngữ Anh ↔ Việt -->
<div class="av-translate-wrapper" id="av-translate-wrapper">
	<button class="av-translate-btn" id="av-translate-toggle" title="Chuyển ngôn ngữ / Switch Language">
		<span class="av-flag" id="av-current-flag">🇺🇸</span>
		<span class="av-lang-label" id="av-current-lang">EN</span>
		<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="7 10 12 15 17 10"/></svg>
	</button>
</div>

<div class="hotline">
	<a target="_blank" href="https://wa.me/0913311911" class="whatsapp">
		<img width="36" height="36" src="https://img.icons8.com/ios-filled/50/FFD700/whatsapp.png" alt="whatsapp--v1" />
	</a>
	<a target="_blank" href="https://m.me/108774684133078" class="messenger">
		<img width="36" height="36" src="https://img.icons8.com/ios-filled/50/FFD700/facebook-messenger.png"
			alt="messenger" />
	</a>
	<a href="tel:0974427088" class="phone">
		<img width="36" height="36" src="https://img.icons8.com/ios-filled/50/FFD700/phone.png" alt="phone" />
	</a>
</div>
<button id="backToTop" style="opacity: 0; visibility: hidden;">↑</button>



<!-- Google Translate Script -->
<script type="text/javascript">
	function googleTranslateElementInit() {
		new google.translate.TranslateElement({
			pageLanguage: 'en',
			includedLanguages: 'en,vi',
			layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
			autoDisplay: false
		}, 'google_translate_element');
	}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script type="text/javascript">
	(function() {
		// Đọc ngôn ngữ đã chọn từ cookie
		function getCookieLang() {
			var match = document.cookie.match(/googtrans=\/[a-z]+\/([a-z]+)/);
			return match ? match[1] : 'en';
		}

		function setGoogleTranslateLang(lang) {
			// Xóa cookie cũ
			var domain = window.location.hostname;
			document.cookie = 'googtrans=/en/' + lang + '; path=/; domain=' + domain;
			document.cookie = 'googtrans=/en/' + lang + '; path=/';
			window.location.reload();
		}

		function updateButton(lang) {
			var flagEl = document.getElementById('av-current-flag');
			var labelEl = document.getElementById('av-current-lang');
			if (!flagEl || !labelEl) return;
			if (lang === 'vi') {
				flagEl.textContent = '🇻🇳';
				labelEl.textContent = 'VI';
			} else {
				flagEl.textContent = '🇺🇸';
				labelEl.textContent = 'EN';
			}
		}

		document.addEventListener('DOMContentLoaded', function() {
			var currentLang = getCookieLang();
			updateButton(currentLang);

			document.getElementById('av-translate-toggle').addEventListener('click', function() {
				var lang = getCookieLang();
				var newLang = (lang === 'vi') ? 'en' : 'vi';
				setGoogleTranslateLang(newLang);
			});
		});
	})();
</script>
{!! Theme::footer() !!}
{{-- <script id="sbinit" src="https://hoabinhclub.com/vendor/core/modules/chatsupport/js/min/main.min.js?lang=en">
</script>
<script type="text/javascript">
	jQuery(document).on("SBReady", function () {
	  SBChat.initChat();
	  $(".sb-chat .sb-scroll-area .sb-header .sb-text").html("Hotline: 0939.311.911 - 0913.311.911");
	  SBChat.popup({"close" : true });
	 });
</script> --}}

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
<script id="sbinit" src="https://hoabinhclub.com/vendor/core/modules/chatsupport/js/min/main.min.js?lang=en"></script>
<script>
	jQuery(document).on("SBReady", function() {
		setTimeout(() => {
			SBChat.initChat();
		}, 5000);
    
  });
</script>
</body>

</html>