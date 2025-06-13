<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Utility\CategoryUtility;
use App\Models\Category;
class CategoryCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'RESULT' => "Succeed",
            'STATUS_CODE' => "1",
            'STATUS_MESSAGE' =>"Execution was successful.You can proceed.",
            'data' => $this->collection->map(function($data) {
                $banner ='';
                if(uploaded_asset($data->banner)) {
                    $banner = uploaded_asset($data->banner);
                }
                $icon ='';
                if(uploaded_asset(uploaded_asset($data->icon))) {
                    $icon = uploaded_asset($data->icon);
                }

                $childCats = CategoryUtility::get_immediate_children($data->id);
                foreach($childCats as $child){
                    $child['number_of_children'] = CategoryUtility::get_immediate_children_count($child->id);
                    $child['subcategories'] = CategoryUtility::get_immediate_children($child->id);
                }

                return [
                    'id' => $data->id,
                    'name' => $data->getTranslation('name'),
                    'banner' => $banner,
                    'icon' => $icon,
                    'number_of_children' => CategoryUtility::get_immediate_children_count($data->id),
                    'subcategories' => $childCats,
                    // 'links' => [
                    //     'products' => route('api.products.category', $data->id),
                    //     'sub_categories' => route('subCategories.index', $data->id)
                    // ]
                ];
            })
        ];
    }

    public function with($request)
    {
        // return [
        //     'RESULT' => "Succeed",
        //     "STATUS_CODE" => "1",
        //     "STATUS_MESSAGE" =>"Execution was successful.You can proceed.",
        //     'status' => 200
        // ];
    }
}
