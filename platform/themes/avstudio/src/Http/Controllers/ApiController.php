<?php

namespace Theme\Avstudio\Http\Controllers;

use Auth;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Theme\Http\Controllers\PublicController;
use Botble\Slug\Repositories\Interfaces\SlugInterface;
use Botble\Blog\Repositories\Interfaces\CategoryInterface;
use Botble\Blog\Repositories\Interfaces\PostInterface;
use Botble\Gallery\Repositories\Interfaces\GalleryInterface;
use Botble\Theme\Events\RenderingSingleEvent;
use Botble\Quickquote\Models\Quickquote;
use Theme\Avstudio\Http\Requests\QuoteRequest;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Botble\Gallery\Models\Gallery as GalleryModel;
use Theme;
use Illuminate\Support\Facades\File;
use Response;
use Botble\Base\Supports\EmailHandler;
use Botble\Setting\Supports\SettingStore;
use DB;

class ApiController extends PublicController
{
	
	protected $categoryRepository;
	protected $slugRepository;
	protected $postRepository;

	protected $galleryRepository;
	
	 public function __construct(
        CategoryInterface $categoryRepository,
        SlugInterface $slugRepository,
        PostInterface $postRepository,
        GalleryInterface $galleryRepository
       
    ) {
        $this->categories = $categoryRepository;
        $this->slug = $slugRepository;
        $this->post = $postRepository;
        $this->gallery = $galleryRepository;
        
    
    }
    /**
     * {@inheritDoc}
     */
    public function getPostCount()
    {
	    $posts = $this->post->getByCategory(85)->count();
	  //dd($posts);
	   return Response::json(['maxpost' => $posts]);
    }
    
    public function getPost(Request $request){
	    
	   $posts = $this->post->getByCategory(85, 10, 0, $request->page);
	   $infinity_post = Theme::partial('infinity-post', ['posts' => $posts]);
	   
	    return Response::json(['html' => $infinity_post]);
    }

    
}
