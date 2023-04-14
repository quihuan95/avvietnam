<?php
use Botble\Blog\Repositories\Interfaces\CategoryInterface;
use Botble\Blog\Repositories\Interfaces\PostInterface;

\Menu::addMenuLocation('menu-top-left', 'Top Menu Left');
\Menu::addMenuLocation('menu-top-right', 'Top Menu Right');



register_page_template([
    'default' => 'Default'
]);

register_sidebar([
    'id'          => 'second_sidebar',
    'name'        => 'Second sidebar',
    'description' => 'This is a sample sidebar for avstudio theme',
]);

theme_option()
->setField([
    'id'         => 'address1',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Địa chỉ Miền Bắc',
    'attributes' => [
        'name'    => 'address1',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập địa chỉ Hà Nội',
        ]
    ]
])
->setField([
    'id'         => 'hotline1',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Hotline Miền Bắc',
    'attributes' => [
        'name'    => 'hotline1',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập hotline Hà Nội',
        ]
    ]
])
->setField([
    'id'         => 'address2',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Địa chỉ Miền trung',
    'attributes' => [
        'name'    => 'address2',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập địa chỉ Đà Nẵng',
        ]
    ]
])
->setField([
    'id'         => 'hotline2',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Hotline Miền Trung',
    'attributes' => [
        'name'    => 'hotline2',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập hotline Đà Nẵng',
        ]
    ]
])
->setField([
    'id'         => 'address3',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Địa chỉ Miền Nam',
    'attributes' => [
        'name'    => 'address3',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập địa chỉ TP.HCM',
        ]
    ]
])
->setField([
    'id'         => 'hotline3',
    'section_id' => 'opt-text-subsection-general',
    'type'       => 'text',
    'label'      => 'Hotline Miền Nam',
    'attributes' => [
        'name'    => 'hotline3',
        'value'   => '',
        'options' => [
            'class'        => 'form-control',
            'placeholder'  => 'Nhập hotline Miền Nam',
        ]
    ]
])
    ->setField([
        'id'         => 'copyright',
        'section_id' => 'opt-text-subsection-general',
        'type'       => 'text',
        'label'      => __('Copyright'),
        'attributes' => [
            'name'    => 'copyright',
            'value'   => '© 2020 Botble Technologies. All right reserved.',
            'options' => [
                'class'        => 'form-control',
                'placeholder'  => __('Change copyright'),
                'data-counter' => 250,
            ]
        ],
        'helper' => __('Copyright on footer of site'),
    ]);

add_action('init', function () {
    config(['filesystems.disks.public.root' => public_path('storage')]);
}, 124);


add_shortcode('products-by-cat-id', 'Products By Catalog Id', 'Products By Catalog Id', function($args) {
   $attributes = $args->toArray();

   $catalogId = $attributes['catalogid'];


   $catalogParentItem = get_category_by_id($catalogId);
   $featuredImage = get_field($catalogParentItem, 'image');

   $catalogName = $attributes['catalogname'] ?? $catalogParentItem->name;


   $relatedIds = app(CategoryInterface::class)->getAllRelatedChildrenIds($catalogId);

    // or
    return Theme::partial('shortcodes.products-by-cat-id',
    compact(
        'catalogId',
        'catalogName',
        'catalogParentItem',
        'featuredImage',
        'relatedIds'));
});


function getThumbYoutube($video_id){
	return "http://img.youtube.com/vi/".$video_id."/maxresdefault.jpg";
}

function breadcrumbs($id, $post = []) {
	 $row = app(CategoryInterface::class)->findById($id);
	 $home = '<li class="breadcrumb-item"> <a title="Trang chủ" href="/"><i class="glyphicon glyphicon-home"></i> '.__("home").' </a> </li> ';
    if($row->parent_id == 0) {
        $result = $home . '<li class="breadcrumb-item"> <a title="'.$row->name.'" href="'.$row->url.'">'.$row->name.'</a> </li> ';
    } else {
        $result = breadcrumbs($row->parent_id);
        $result.= '<li> <a title="'.$row->name.'" href="' .$row->url.'">'.$row->name.'</a> </li> ';

      }
     if(!empty($post)){
	    $result.= '<li> <a title="'.$post->name.'" href="' .$post->url.'">'.$post->name.'</a> </li> ';
     }

     return $result;
      }

function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}

function cut_string($str,$len,$more)
		   {
    if ($str=="" || $str==NULL) return $str;
    if (is_array($str)) return $str;
    $str = trim($str);
    if (strlen($str) <= $len) return $str;
    $str = substr($str,0,$len);
    if ($str != "")
    {
        if (!substr_count($str," "))
        {
            if ($more) $str .= "...";
            return $str;
        }
        while(strlen($str) && ($str[strlen($str)-1] != " "))
        {
            $str = substr($str,0,-1);
        }
        $str = substr($str,0,-1);
        if ($more) $str .= "...";
    }
    return $str;
}
