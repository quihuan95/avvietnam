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
use ZipArchive;
use MailVariable;
use Botble\Base\Supports\EmailHandler;
use Botble\Setting\Supports\SettingStore;
use DB;

class AvstudioController extends PublicController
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
  public function getIndex(BaseHttpResponse $response)
  {
    //return parent::getIndex($response);
    //return Theme::scope('index')->render();
    Theme::breadcrumb()->add(__("Home"), url("/"));

    event(RenderingHomePageEvent::class);
    if (app()->getLocale() == "vi") {
      return Theme::scope("index_vi")->render();
    }
    return Theme::scope("index")->render();
  }

  /**
   * {@inheritDoc}
   */
  public function getView(BaseHttpResponse $response, $key = null)
  {
    // return parent::getView($response, $key);

    if (empty($key)) {
      return $this->getIndex($response);
    }
    $data = [];

    $slug = $this->slug->getFirstBy(["key" => $key, "prefix" => ""]);

    if (!$slug) {
      abort(404);
    }

    $result = apply_filters(BASE_FILTER_PUBLIC_SINGLE_DATA, $slug);

    if (isset($result["slug"]) && $result["slug"] !== $key) {
      return $response->setNextUrl(route("public.single", $result["slug"]));
    }

    event(new RenderingSingleEvent($slug));

    if (!empty($result) && is_array($result)) {
      $data = $result["data"];




      if ($result["view"] == "category") {
        $data = $this->getViewCategory($slug->reference_id);
      } elseif ($result["view"] == "post") {
        $data = $this->getViewPost($result);

        $post = $data['post'];
        if ($post->categories->toArray()[0]['id'] !== 85) { // !=news
          $result["view"] = 'equipment';
        }
        //$post->categories->toArray()[0]['id']
      }


      if ($key == "about-us") {
        $result["view"] = $key;
      }

      if ($key == "quick-quote") {
        $result["view"] = $key;
      }

      if ($key == "video") {
        $result["view"] = $key;
      }



      if ($key == "news") {
        $result["view"] = $key;
      }

      if ($key == "tin-tuc") {
        $result["view"] = "news";
      }

      if ($key == "test-hls") {
        $result["view"] = "test";
      }
      /*elseif($key == 'services'){
		        $result['view'] = $key;
	        }*/

      // dd($data->data);
      return Theme::scope(
        $result["view"],
        $data,
        Arr::get($data, "default_view")
      )->render();
    }

    abort(404);
  }

  public function getViewCategory($slugRelatedId)
  {
    $categories = $this->categories->findById($slugRelatedId);

    $image = get_field($categories, "image");

    $childrenIds = $this->categories->getAllRelatedChildrenIds($categories->id);
    $hasChild = count($childrenIds);

    $allBy = $this->categories->getAllCategories([
      "parent_id" => $slugRelatedId,
    ]);

    $posts = $this->post->getByCategory($slugRelatedId, 100);
    return [
      "name" => $categories->name,
      "id" => $categories->id,
      "image" => $image,
      "description" => $categories->description,
      "hasChild" => $hasChild,
      "categories" => $allBy,
      "posts" => $posts,
    ];
  }

  public function getViewPost($result)
  {
    $data = $result["data"]["post"];
    $parent = 0;
    if ($data->categories->first()->parent_id != 0) {
      $parent = $this->categories->findById(
        $data->categories->first()->parent_id
      );
    }
    $result["data"]["parent"] = $parent;
    return $result["data"];
  }

  public function getGallery(Request $request)
  {
    if ($request->ajax()) {
      $id = $request->id;

      $condition = [
        "id" => $id,
        "status" => BaseStatusEnum::PUBLISHED,
      ];

      // if (Auth::check() && request("preview")) {
      //   Arr::forget($condition, "status");
      // }

      $gallery = GalleryModel::findOrFail($id);

      //return Response::json($gallery);

      if (!$gallery) {
        abort(404);
      }

      do_action(
        BASE_ACTION_PUBLIC_RENDER_SINGLE,
        GALLERY_MODULE_SCREEN_NAME,
        $gallery
      );

      $source = [];

      $video = get_field($gallery, "video");
      if ($video) {
        $source[] = [
          "src" => $video,
          // 'poster' => 'https://sachinchoolur.github.io/lightGallery/static/img/videos/y-video1-cover.jpg',
          "thumb" => $this->get_youtube_id_from_url($video),
          //'subHtml' => '<h4>'.$gallery->name . '</h4><p>&nbsp;</p> <p> ' . nl2br($gallery->description) . '</p>'
          "subHtml" => Theme::partial("subhtml", ["gallery" => $gallery]),
        ];
      }

      foreach (gallery_meta_data($gallery) as $item):
        $src = get_object_image(Arr::get($item, "img"));

        $source[] = [
          "src" => $src,
          // 'poster' => 'https://sachinchoolur.github.io/lightGallery/static/img/videos/y-video1-cover.jpg',
          "thumb" => get_object_image(Arr::get($item, "img")),
          "subHtml" => Theme::partial("subhtml", ["gallery" => $gallery]),
        ];
      endforeach;

      // return Response::json(['info' => $gallery, 'data' => gallery_meta_data($gallery)], 200);
      return Response::json(
        ["info" => $gallery, "id" => $id, "source" => $source],
        200
      );
    }
  }

  function get_youtube_id_from_url($url)
  {
    preg_match(
      "/(http(s|):|)\/\/(www\.|)yout(.*?)\/(embed\/|watch.*?v=|)([a-z_A-Z0-9\-]{11})/i",
      $url,
      $results
    );
    return $results[6];
  }

  /*
company: "sfsfsd"
email: "louis.standbyme@gmail.com"
event_finishdate: null
event_location: "fsdfdffas"
event_startdate: "sdfsdf"
first_name: "CAO MINH"
last_name: "TUAN"
note: "asdfsfdsfdf"
phone: "0987923793"
receive: (4) ["2", "3", "4", "5"]
services: (2) ["1", "3"]
venue_name: "fdsfdf"
*/

  public function saveQuickQuote(
    QuoteRequest $request,
    SettingStore $setting,
    EmailHandler $emailHandler
  ) {
    $quickquote = new Quickquote();
    $quickquote->first_name = $request->first_name;
    $quickquote->last_name = $request->last_name;
    $quickquote->email = $request->email;
    $quickquote->company = $request->company;
    $quickquote->phone = $request->phone;
    $quickquote->event_location = $request->event_location;
    $quickquote->venue_name = $request->venue_name;
    $quickquote->event_startdate = $request->event_startdate;
    $quickquote->event_finishdate = $request->event_finishdate;
    if ($request->has("services")) {
      $quickquote->services = implode(",", $request->services);
    }
    $quickquote->note = $request->note;
    if ($request->has("receive")) {
      $quickquote->receive = implode(",", $request->receive);
    }
    $quickquote->current_url = $request->current_url;
    $quickquote->save();

    if ($request->hasFile("attach")) {
      $file = $request->attach;
      $filename = $file->store("photos/" . $quickquote->id);
      $update = Quickquote::find($quickquote->id);
      $update->attach = $file->getClientOriginalName();
      $update->save();
    }

    /* MailVariable::setModule('quickquote')
                    ->setVariableValues([
                        'first_name'   => '09232333' ?? 'N/A'
                    ]);
                    */
    try {
      $data = Quickquote::find($quickquote->id)->toArray();

      // $content = Theme::scope('quick-quote-email-template', $data)->render();
      // $content =  $emailHandler->setEmailTemplate('quickquote::note');
      // $content = get_setting_email_template_content('plugins', 'quickquote', 'notice');

      $emailHandler
        ->send(
          Theme::partial("quick-quote-email-template", $data),
          $setting->get(
            "plugins_contact_notice_subject",
            "Your Infomation Quick quote"
          ),
          ['cskh2@hoabinh-group.com', 'webmaster@hoabinh-group.com']
        );
    } catch (Exception $exception) {
      return $response->setError()->setMessage($exception->getMessage());
    }

    return back()->with(
      "success",
      "Thank you for submitting your event information."
    );

    /* if($request->ajax()){
			return Response::json();
		}
		*/
  }

  public function attach($id)
  {

    $zip = new ZipArchive();

    $fileName = "attach.zip";

    if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {
      $files = File::files(public_path("storage/photos/" . $id));

      foreach ($files as $key => $value) {
        $relativeNameInZipFile = basename($value);
        $zip->addFile($value, $relativeNameInZipFile);
      }

      $zip->close();
    }

    header("Content-type: application/zip");
    header("Content-Disposition: attachment; filename=" . $fileName);
    header("Pragma: no-cache");
    header("Expires: 0");
    readfile(public_path($fileName));
    exit();
  }

  public function getPostByDate(Request $request)
  {
    $year = $request->segment(1);
    $month = $request->segment(2);
    $data = [];
    $categories = $this->categories->findById(85);

    $posts = DB::table("posts AS p")
      ->select("p.*", "s.key as url")
      ->join("post_categories", "post_categories.post_id", "=", "p.id")
      ->join("categories", "post_categories.category_id", "=", "categories.id")
      ->join("language_meta as l", "l.reference_id", "=", "p.id")
      ->join("slugs as s", "s.reference_id", "=", "p.id")
      ->where("categories.id", 85)
      ->where("l.reference_type", "Botble\Blog\Models\Post")
      ->where("s.reference_type", "Botble\Blog\Models\Post")
      ->where("l.lang_meta_code", "en_US")
      //->whereRaw('YEAR(p.created_at)', '2020')
      //->whereRaw('MONTH(p.created_at)', '04')
      ->whereRaw("DATE_FORMAT(p.created_at, '%Y' ) = $year")
      ->whereRaw("DATE_FORMAT(p.created_at, '%m' ) = $month")
      ->orderBy("p.created_at", "desc")
      ->get();

    if (empty($posts)) {
      abort(404);
    }

    $data = [
      "name" => $categories->name,
      "id" => $categories->id,
      "description" => $categories->description,
      "posts" => $posts,
      "postByDate" => true,
    ];

    return Theme::scope(
      "news",
      $data,
      Arr::get($data, "default_view")
    )->render();
  }
  /**
   * {@inheritDoc}
   */
  public function getSiteMap()
  {
    return parent::getSiteMap();
  }

  public function testHls()
  {
    return Theme::scope("test")->render();
  }
}
