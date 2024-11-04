<?php

namespace App\Http\Controllers;
use App\Models\ParentCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class ParentCategoryController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_product_categories'])->only('index');
        $this->middleware(['permission:add_product_category'])->only('create');
        $this->middleware(['permission:edit_product_category'])->only('edit');
        $this->middleware(['permission:delete_product_category'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search = null;
        $categories  = ParentCategory::orderBy('id', 'desc');
        if ($request->has('search')){
            $sort_search = $request->search;
            $categories = $categories->where('name', 'like', '%'.$sort_search.'%');
        }
        $categories = $categories->paginate(15);
        return view('backend.product.parent-category.index', compact('categories', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where('parent_id', 0)->get();

        return view('backend.product.parent-category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $category = new ParentCategory;
        $category->category_name = $request->name;
        $category->color_code = $request->color_code;
        $category->icon = $request->icon;
        $category->child_cat_ids = json_encode($request->parent_id);

        $category->save();

        flash(translate('Category has been inserted successfully'))->success();
        return redirect()->route('parent-categories.index');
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
        $category = ParentCategory::findOrFail($id);
        $categories = Category::where('parent_id', 0)->get();

        return view('backend.product.parent-category.edit', compact('category', 'categories', 'lang'));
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
        $category = ParentCategory::findOrFail($id);
        $category->category_name = $request->name;
        $category->color_code = $request->color_code;
        $category->icon = $request->icon;
        $category->child_cat_ids = json_encode($request->parent_id);

        $category->save();

        flash(translate('Category has been updated successfully'))->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = ParentCategory::findOrFail($id);
       
        $category->delete();
        flash(translate('Category has been deleted successfully'))->success();
        return redirect()->route('parent-categories.index');
    }
}
