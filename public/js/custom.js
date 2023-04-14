function navtext(selector)
        {
            var nav;
            if(selector){
                nav = ["<img src='/public/img/arrow-light-left.png'>","<img src='public/img/arrow-ligh-right.png'>"];
            }else{
                nav = '';
            }
            return nav;
        }

            $('.owl-carousel').each(function(index, el){
        var countItem = $(el).data('items') ?? 1;
        var autoWidth = $(el).data('autowidth') ?? false;
        var autoplay = $(el).data('autoplay') ?? true;
        var margin = $(el).data('margin') ?? 5;
        var nav = $(el).data('nav') ?? false;
        var navText = ["<img src='/public/img/arrow-light-left.png'>","<img src='public/img/arrow-ligh-right.png'>"];
        if(($(this).attr('id') == 'our-clients-horizontal-slider') || ($(this).attr('id') ==  'av-category-horizontal-slider')){
        if(!isMobile())	{
            countItem = 5;
            }
            if($(this).attr('id') ==  'av-category-horizontal-slider'){
                if(!isMobile())	{
                autoWidth = true;
                margin = 50;
                //autoplay = true;
                }

            }

        }


            if($(this).attr('id') ==  'our-clients-slider'){
                navText = '';
                autoplay = false;
            }

            if($(this).attr('id') ==  'av-detail-description-image'){
                countItem = 3;
                autoplay = true;
                //navText = navtext($(this).attr("data-navtext"));
            console.log('navText',$(this).attr("data-navtext"));

            }

            if($(this).attr('id') ==  'our-clients-horizontal-slider2'){
                countItem = 5;
                navText = '';
                autoplay = true;
            }

    var countItemMobile600 = $(el).data('items-600') ?? countItem;
    var countItemMobile1000 = $(el).data('items-1000') ?? countItem;

    var owl = $(this).owlCarousel({
            loop:true,
            margin:margin,
            nav,
            autoWidth: autoWidth,
            autoplay: autoplay,
            navText: navText,
            autoplayHoverPause: true,
            responsive:{
                0:{
                    items:1
                },
                600:{
                    items:countItemMobile600
                },
                1000:{
                    items:countItemMobile1000
                }
            }
        });

        if($(this).attr('id') == 'our-clients-slider'){
            owl.owlCarousel({
            dotsContainer: '#our-clients-slider-dots'
          });

          $('#our-clients-slider-dots .owl-dot').click(function () {
              $(this).siblings().removeClass('active');
              $(this).addClass('active');
  owl.trigger('to.owl.carousel', [$(this).index(), 300]);
          });

          owl.on('changed.owl.carousel', function(event) {
              let index = event.item.index - 3;
              $("#our-clients-slider-dots").children("li").removeClass('active');
              $("#our-clients-slider-dots").children("li:eq("+ index +")").addClass("active");
            console.log('event',event.item.index - 2);
        });
        }



        //owl.trigger('owl.play',2000);

        });

// $.fn.liveBorder = function(options){
//     var settings = $.extend({}, {top: false, right: false, bottom: true, left: false}, options);
//     var border = $("<div>").addClass("live-border");
//
//     if(settings.top)
//         border.append($("<div>", {class: "border top"}).append($("<div>", {class: "bar"})));
//     if(settings.right)
//         border.append($("<div>", {class: "border right"}).append($("<div>", {class: "bar"})));
//     if(settings.bottom)
//         border.append($("<div>", {class: "border bottom"}).append($("<div>", {class: "bar"})));
//     if(settings.left)
//         border.append($("<div>", {class: "border left"}).append($("<div>", {class: "bar"})));
//
//     border.insertAfter($(this));
//     $(this).detach().appendTo(border);
// }

function getLightHtmlByPosition(lighttype){
			 let htmlAVService = '';

    	htmlAVService += '<ul>';
		htmlAVService += '<li>';
		htmlAVService += '<img src="/public/img/'+lighttype+'.png" alt="'+lighttype+'" width="60" >';
		htmlAVService += '</li>';
		htmlAVService += '<li>';
		htmlAVService += '<img src="/public/img/'+lighttype+'.png" alt="'+lighttype+'" width="60" >';
		htmlAVService += '</li>';
		htmlAVService += '<li>';
		htmlAVService += '<img src="/public/img/'+lighttype+'.png" alt="'+lighttype+'" width="60" >';
		htmlAVService += '</li>';
		htmlAVService += '</ul>';

		return htmlAVService;

		}

function isMobile() {
    var a = navigator.userAgent||navigator.vendor||window.opera;
    return /(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4));
}

console.log($(window).width());
	$(document).ready(function(){

if(isMobile()){
	console.log('mobile');

		$('li.menu-large [class=dropdown-toggle]').on('click', function(event) {
			console.log(event);
			event.preventDefault();
			event.stopPropagation();
			$(this).parent().siblings().removeClass('open');
			$(this).parent().toggleClass('open');
		});
}else{
	console.log('not mobile');
}





		$("#banner .owl-prev img, #our-clients-slider .owl-prev img, #av-category-horizontal-slider .owl-prev img").hover(function(){
			$(this).attr('src', '/public/img/arrow-light-left-hover.png');
		},function(){
			$(this).attr('src', '/public/img/arrow-light-left.png');

		});

		$("#banner .owl-next img, #our-clients-slider .owl-next img, #av-category-horizontal-slider .owl-next img").hover(function(){
			$(this).attr('src', '/public/img/arrow-light-right-hover.png');
		},function(){
			$(this).attr('src', '/public/img/arrow-ligh-right.png');

		});

		$(".av-item > a").hover(function(){
			$(this).children('img').removeClass('grayscale');
			$(this).children('img').addClass('grayscale-hover');
		},function(){
			$(this).children('img').removeClass('grayscale-hover');
			$(this).children('img').addClass('grayscale');
		});

		// $("#av-object-first").html('');
		 //$("#av-object-last").html('');
	if(!isMobile()){
		$(window).scroll(function() {
    var height = $(window).scrollTop();

    if(height  > 10) {
         $("#top-navbar-menu").css('background', 'rgb(0, 0, 0, 0.9) url(/public/img/khungsat-ngang.png) repeat-x top left');
         $("#top-navbar-menu").css('background-size', '125px 40px');
        // $("#top-navbar-menu").css('margin-top', '0px');
    }else{
	    $("#top-navbar-menu").css('background', 'url(/public/img/khungsat-ngang.png) repeat-x top left');
	    $("#top-navbar-menu").css('background-size', '125px 40px');
	    // $("#top-navbar-menu").css('margin-top', '20px');
    }

    AVServicePositionTOP = 0;
    AVOurClientsTOP = 0;
    AVContactTOP = 0;
    AVLast = 0;

    if($(".section-01").length > 0){
    var AVServicePosition = $(".section-01").position();
     AVServicePositionTOP = AVServicePosition.top - 150;
     }
      if($(".section-02").length > 0){
    var AVOurClients = $(".section-02").position();
    AVOurClientsTOP = AVOurClients.top - 230;
      }
      if($(".section-03").length > 0){
    var AVContact = $(".section-03").position();
    AVContactTOP = AVContact.top - 20;
    }

    if($(".section-04").length > 0){
    var AVLast = $(".section-04").position();
    }
   // var htmlAVService = '';

   var spaceTop = '250px';



/*
  console.log('height', height);
   console.log('AVServicePosition', AVServicePositionTOP);
   console.log('AVOurClients.top', AVOurClientsTOP);
   console.log('AVContact.top', AVContact.top);*/

   if(AVServicePositionTOP != 0 && height <= AVServicePositionTOP){
	   spaceTop = '100px';

	   $("#av-object-first").html('<img src="/public/img/loa-line-array.png" alt="loa-line-array" width="90" >');
	  $("#av-object-last").html('<img src="/public/img/loa-line-array.png" alt="loa-line-array" width="90" >');

   }else if(height > AVServicePositionTOP && height < AVOurClientsTOP){
	  // alert(1);


	 // $("#top-navbar-menu").css('opacity', '0.8');
	 let htmlAVServiceLeft = getLightHtmlByPosition('light-type-1-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-1-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object-last").html(htmlAVServiceRight);
   }else if((height >= AVOurClientsTOP) && (height < AVContactTOP)){
	 let htmlAVServiceLeft = getLightHtmlByPosition('light-type-2-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-2-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object-last").html(htmlAVServiceRight);
   }else if((height >= AVContactTOP) && ( height < AVLast.top)){
	 let htmlAVServiceLeft = getLightHtmlByPosition('light-type-3-left-off');
	  htmlAVServiceRight = getLightHtmlByPosition('light-type-3-right-off');
	  $("#av-object-first").html(htmlAVServiceLeft);
	  $("#av-object-last").html(htmlAVServiceRight);
   }else if(height > AVLast.top + 200){
	   $("#av-object-first").html('');
	  $("#av-object-last").html('');
   }

    $("#av-object-first").css('top',spaceTop);
   $("#av-object-last").css('top',spaceTop);
	});
	}


	});
