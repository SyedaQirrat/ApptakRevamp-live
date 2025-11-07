<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageTranslation;


class PageController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:add_website_page'])->only('create');
        $this->middleware(['permission:edit_website_page'])->only('edit');
        $this->middleware(['permission:delete_website_page'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.website_settings.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
    // 1) Single, unified validation (will reject duplicate slugs)
    $data = $request->validate([
        'title'               => 'required|string|max:255',
        'slug'                => 'required|string|max:255|unique:pages,slug',
        'content'             => 'nullable|string',
        'meta_title'          => 'nullable|string|max:255',
        'meta_description'    => 'nullable|string|max:500',
        'keywords'            => 'nullable|string',
        'meta_image'          => 'nullable|string',
        'mobile_slider_name'  => 'nullable|string|max:255',
        'banner_position'     => 'required|in:top-left,top-right,center,bottom-left,bottom-right',
    ]);

    // 2) Normalize slug & add type
    $data['slug'] = preg_replace(
        '/[^A-Za-z0-9\-]/',
        '',
        str_replace(' ', '-', $data['slug'])
    );
    $data['type'] = 'custom_page';

    // 3) Create Page
    $page = Page::create($data);

    // 4) Create (or update) translation for default language
    PageTranslation::updateOrCreate(
        ['page_id' => $page->id, 'lang' => env('DEFAULT_LANGUAGE')],
        ['title'   => $data['title'],
         'content' => $data['content']]
    );

    // 5) Feedback & redirect
    flash(translate('New page has been created successfully'))->success();
    return redirect()->route('website.pages');
}


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function edit(Request $request, $id)
   {
        $lang = $request->lang;
        $page_name = $request->page;
        $page = Page::where('slug', $id)->first();
        if($page != null){
          if ($page_name == 'home') {
            return view('backend.website_settings.pages.home_page_edit', compact('page','lang'));
          }
          else{
            return view('backend.website_settings.pages.edit', compact('page','lang'));
          }
        }
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
{
    // 1) Fetch or fail
    $page = Page::findOrFail($id);

    // 2) Unified validation
    $data = $request->validate([
        'title'               => 'required|string|max:255',
        'slug'                => 'required|string|max:255|unique:pages,slug,' . $id,
        'content'             => 'nullable|string',
        'meta_title'          => 'nullable|string|max:255',
        'meta_description'    => 'nullable|string|max:500',
        'keywords'            => 'nullable|string',
        'meta_image'          => 'nullable|string',
        'mobile_slider_name'  => 'nullable|string|max:255',
        'banner_position'     => 'required|in:top-left,top-right,center,bottom-left,bottom-right',
    ]);

    // 3) Normalize slug if custom
    if ($page->type === 'custom_page') {
        $data['slug'] = preg_replace(
            '/[^A-Za-z0-9\-]/',
            '',
            str_replace(' ', '-', $data['slug'])
        );
    } else {
        // ensure we don’t accidentally change slug for system pages
        unset($data['slug']);
    }

    // 4) Persist main Page
    $page->update($data);

    // 5) Persist translation (for the current lang or default)
    PageTranslation::updateOrCreate(
        ['page_id' => $page->id, 'lang' => $request->lang ?? env('DEFAULT_LANGUAGE')],
        ['title'   => $data['title'], 'content' => $data['content']]
    );

    // 6) Flash & redirect
    flash(translate('Page has been updated successfully'))->success();
    return redirect()->route('website.pages');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        $page->page_translations()->delete();

        if(Page::destroy($id)){
            flash(translate('Page has been deleted successfully'))->success();
            return redirect()->back();
        }
        return back();
    }

    public function show_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return view('frontend.custom_page', compact('page'));
        }
        abort(404);
    }
    public function mobile_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return view('frontend.m_custom_page', compact('page'));
        }
        abort(404);
    }
}
