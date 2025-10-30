<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Sub2category;
use Illuminate\Http\Request;

class Sub2categoryController extends Controller
{

    public function index()
    {
        $pageTitle     = 'All Sub2categories';
        $subcategories = Subcategory::searchable(['name'])->with('category')->orderBy('id', 'DESC')->paginate(getPaginate());
        $sub2categories = Sub2category::searchable(['name'])->with('subcategory')->orderBy('id', 'DESC')->paginate(getPaginate());
        return view('admin.sub2category.index', compact('pageTitle', 'subcategories', 'sub2categories'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate(
            [
                'subcategory_id' => 'required|exists:subcategories,id',
                'name'        => 'required',
            ]
        );

        if ($id) {
            $subcategory     = Sub2category::findOrFail($id);
            $notification = 'Sub2category updated successfully';
        } else {
            $subcategory     = new Sub2category();
            $notification = 'Sub2category added successfully';
        }

        $subcategory->subcategory_id = $request->subcategory_id;
        $subcategory->name = $request->name;
        $subcategory->save();
        $notify[] = ['success',  $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Sub2category::changeStatus($id);
    }

    public function feature($id)
    {
        return Sub2category::changeStatus($id, 'is_featured');
    }

    public function popular($id)
    {
        return Sub2category::changeStatus($id, 'is_popular');
    }
}
