<?php

namespace App\Imports;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoryImport extends BaseImport implements ToCollection,  WithHeadingRow
{

    public function collection(Collection $rows)
    {
        foreach ($rows->toArray() as $row) {
            Category::create([
                'id' => $row['cat_code'],
                'parent_id' => $row['pat_cat'],
                'level' => $row['level'],
                'name' => ltrim(rtrim($row['cat_name'])),
                'order_level' => 0,
                'commision_rate' => 0.00,
                'banner' => NULL,
                'icon' => NULL,
                'featured' => 1,
                'top' => 0,
                'digital'=> 0,
                'slug'=> Str::slug($row['cat_name'], '-'),
                'code'=> NULL,
                'meta_title' => $row['cat_name'],
                'meta_description' => NULL,
                'created_at' => $row['entry_date'] == null || $row['entry_date'] == 'NULL' ? \Carbon\Carbon::now() : $row['entry_date'],
                'updated_at' => $row['modify_date'] == null || $row['modify_date'] == 'NULL' ? \Carbon\Carbon::now() : $row['modify_date'],
                'status' => $row['status'],
                'top_banner' => NULL,
                'top_homepage' => NULL,
            ]);
            // if (!is_null($row['mcat_name']) && $row['mcat_name'] != '') {
            //     if (!is_null($row['mcat_name'])) {
            //         $cat = Category::where('name', $row['mcat_name'])->first();
            //         if (is_null($cat)) {
            //             $cat = Category::create([
            //                 'name' => $row['mcat_name'],
            //                 'slug' => $this->slug($row['mcat_name']),
            //                 'status' => 1,
            //             ]);
            //         }
            //         if (!is_null($row['mjcat_name'])) {
            //             $mj_cat = Category::where('name', $row['mjcat_name'])->first();
            //             if (is_null($mj_cat)) {
            //                 $mj_cat = Category::create([
            //                     'name' => $row['mjcat_name'],
            //                     'slug' => $this->slug($row['mjcat_name']),
            //                     'parent_id' => $cat->id,
            //                     'level' => $cat->level + 1,
            //                     'status' => 1,
            //                 ]);
            //             }
            //             if (!is_null($row['scat_name'])) {
            //                 $s_cat = Category::where('name', $row['scat_name'])->first();
            //                 if (is_null($s_cat)) {
            //                      Category::create([
            //                         'name' => $row['scat_name'],
            //                         'slug' => $this->slug($row['scat_name']),
            //                          'parent_id' => $mj_cat->id,
            //                         'level' => $mj_cat->level + 1,
            //                          'status' => 1,
            //                     ]);
            //                 }
            //             }
            //         }
            //     }
            // }
        }
    }
}
