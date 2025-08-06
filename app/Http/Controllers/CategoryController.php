<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
  public function index(){

    //$kategoriler=Category::where('users_id',Auth::id())->get();
  // $kategoriler= Auth::user()->getCategory();
      $kategoriler = Category::where('users_id', Auth::id())->get();


      return view('panel.categories.index',compact('kategoriler'));


  }

  public function createPage(){

      return view('panel.categories.create');
  }

public function postCategory(Request $request){

        $cat=new Category();
        $cat->name =$request-> category_name;
        $cat->is_active = $request->category_status;
        //dd(Auth::id());
        //dd(Auth::check());

        $cat->users_id=  Auth::id();
        $cat->save();
        return redirect()->route('panel.categoryindex')->with(['success'=>'Kategori başarıyla olusturuldu.']);


}


public function update($id){
     // $category = Category::where('id',$id)->get();
    //$category = Category::where('id',1)->first();//AYNI
    $category = Category::find($id);//AYNI
      return view('panel.categories.update',compact('category'));
}

public function updateCategory(Request $request){
     // dd($request->all()); //catName ,catStatus
    //$category =Category::where('name',$request->catName)->first();

    $request->validate([
        'catStatus'=>'min:0|max:1|',
        'catName'=>'min:3| max:20|required',
    ]);

    $category =Category::find($request->catID);

if ($category != null){



    $category->name =$request->catName;
    $category->is_active =$request->catStatus;
    $category->save();
    return redirect()->route('panel.categoryindex')->with(['success'=>'Kategori başarıyla güncellendi.']);

}
else{
    return redirect()->route('panel.categoryindex')->with(['errors'=>'Bir hata oluştu lütfen tekrar deneyiniz.']);


}


}

public function  categoryDelete($id){

    $category=Category::find($id);
    if ($category->deleted_at == null){

        $category->delete();
        return redirect()->route('panel.categoryindex')->with(['success'=>'Kategori başarıyla silindi.']);
    }
else{}
    return redirect()->route('panel.categoryindex')->with(['success'=>'Hata oluştu.']);
}
}
