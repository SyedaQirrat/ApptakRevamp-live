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
            'STATUS_MESSAGE' => "Execution was successful. You can proceed.",
            'data' => $this->collection->map(function ($data) {
                $banner = '';
                if (uploaded_asset($data->banner)) {
                    $banner = uploaded_asset($data->banner);
                }
                $icon = '';
                if (uploaded_asset($data->icon)) {
                    $icon = uploaded_asset($data->icon);
                }
    
                $childCats = CategoryUtility::get_immediate_children($data->id, false, false, ['id', 'name', 'slug', 'banner', 'icon']);
                
                foreach ($childCats as &$child) { // Use reference (&) to modify $child directly
                    if (uploaded_asset($child['banner'])) {
                        $child['banner'] = uploaded_asset($child['banner']);
                    }
                    if (uploaded_asset($child['icon'])) {
                        $child['icon'] = uploaded_asset($child['icon']);
                    }
                    $child['number_of_children'] = CategoryUtility::get_immediate_children_count($child['id']);
                    $child['subcategories'] = CategoryUtility::get_immediate_children($child['id'], false, false, ['id', 'name', 'slug', 'banner', 'icon']);
    
                    foreach ($child['subcategories'] as &$subChild) { // Handle subcategories similarly
                        if (uploaded_asset($subChild['banner'])) {
                            $subChild['banner'] = uploaded_asset($subChild['banner']);
                        }
                        if (uploaded_asset($subChild['icon'])) {
                            $subChild['icon'] = uploaded_asset($subChild['icon']);
                        }
                        $subChild['number_of_children'] = CategoryUtility::get_immediate_children_count($subChild['id']);
                    }
                }
    
                return [
                    'id' => $data->id,
                    'name' => $data->getTranslation('name'),
                    'slug' => $data->slug,
                    'banner' => $banner,
                    'icon' => $icon,
                    'number_of_children' => CategoryUtility::get_immediate_children_count($data->id),
                    'subcategories' => $childCats,
                ];
            })
        ];
    }
    

    public function with($request)
    {
        return [
            // 'RESULT' => "Succeed",
            // "STATUS_CODE" => "1",
            // "STATUS_MESSAGE" =>"Execution was successful.You can proceed.",
            'status' => 200
        ];
    }
}
