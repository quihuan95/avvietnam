<?php
use Botble\Blog\Repositories\Interfaces\PostInterface;

?>

<style>
    .av-category h1.av-title:nth-word(0){
        color: #000 !important;
    }

    .av-category .h1.av-title{
        font-family: "Gilroy";
        text-align: left;
        font-size: 2.3em;
        color: #fff;
        text-transform: uppercase;
        position: relative;
    }

    .av-category .h1.av-title:after {
        content: "";
        background: url(../img/audio/bg-title.png) no-repeat top left;
        width: 560px;
        height: 50px;
        background-size: contain;
        position: absolute;
        float: right;
        top: 50%;
    }

    .av-category .h1.av-title .first-word {
        color: #efc40d !important;
    }

    #av-detail-info{
        margin-top: 100px;
    }

    #av-detail-info .row{
        height: 230px;
    }

    .av-category h2.av-title{
    font-family: "Gilroy";
    text-align: left;
    font-size: 2.3em;
    color: #fff;
    text-transform: uppercase;
    position: relative;
    }

    #av-detail{
        height: auto !important;
    }


    .modal-title{
        font-family: "UTM Avo Bold";
        float: left;
        font-size: 1.6em;
        color: #000;
    }
    .modal-body p{
        font-family: "UTM Avo";
        color: #000;
        text-align: justify;
    }
    .fa-star{
        color: #000;
    }
    .star-rate{
        position: relative;
        top: 10px;
        left: 20px;
    }
    .checked {
    color: red;
    }

    .close{
        font-size: 2em;
    }


.breadcrumb{
    position: relative;
    background: transparent;
}

.breadcrumb-item a{
    text-transform: capitalize;
}

.av-category h1.av-title {
  font-family: "Gilroy";
  text-align: left;
  font-size: 1.8em;
  color: #fff;
  text-transform: uppercase;
  position: relative;
}

.breadcrumb li a:hover,.breadcrumb li a:focus {
    color: #efc40d !important;
}

.av-wrapper{
    display: flex;
    column-gap: 20px;
    flex-direction: column;
    row-gap: 20px;
}

.av-large-thumbnail-item{
    flex: 0 0 40%;
}

.av-large-thumbnail-item img{
    width: 100%;
}



/*#av-category-horizontal-slider .owl-item .item img{
    width: 200px !important;
}
*/

</style>

<section id="main-equipment">

<div class="av-container mt60">

        <div class="row">
            <div class="col-md-10 col-md-offset-1">
            <section class="nav-bread">
                    <ul class="breadcrumb">
                        <?php echo breadcrumbs($post->categories->toArray()[0]['id']); ?>

                    </ul>
                </section>
                <section id="av-detail" class="av-container av-category">
                <h1 class="av-title"><span class="st-word"><?php echo e($post->name); ?></span></h1>
                <div style="clear:both" class="mt60"></div>

                <div class="av-wrapper">
                    <div class="av-large-thumbnail-item">
                        <img class="av-detail-image" src="<?php echo e(get_object_image($post->image, 'large')); ?>">
                    </div>
                    <div class="av-content">
                        <?php echo $post->content; ?>

                    </div>
                </div><!--.av-wrapper-->


                <div style="clear:both">&nbsp;</div>

                <p class="h1 av-title"><span class="st-word">Quick Quote</span></p>
                <?php echo do_shortcode('[quickquote-form][/quickquote-form]'); ?>

                </section>

            </div>


        </div><!-- .row -->

</div><!-- .container -->


</section><!-- #main -->

<?php echo Theme::partial('clients'); ?>


<script>



        $(".st-word").each(function() {
  // Some Vars
  var elText,
      openSpan = '<span class="first-word">',
      closeSpan = '</span>';

  // Make the text into array
  elText = $(this).text().split(" ");

  // Adding the open span to the beginning of the array
  elText.unshift(openSpan);

  // Adding span closing after the first word in each sentence
  elText.splice(2, 0, closeSpan);

  // Make the array into string
  elText = elText.join(" ");

  // Change the html of each element to style it
  $(this).html(elText);
});

console.log('av-title-length',$(".av-title").length);
    </script>

<?php /**PATH /www/wwwroot/avvietnam.com/platform/themes/avstudio/views/equipment.blade.php ENDPATH**/ ?>