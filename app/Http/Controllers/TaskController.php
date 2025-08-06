<?php

namespace App\Http\Controllers;


use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
   public function createPage(){
       $categories = Category::where('users_id',Auth::user()->id)->get();
       return view('panel.tasks.create',compact('categories'));
   }

 public function addtask(request $request)
 {//dump and die
     //dd($request->all());
     $request->validate([
         'title' => 'required|max:15|min:5',
     ]);

        $task = new Task();
        $task->category_id=$request->category;
       $task->title=$request->title;
       $task->content =$request->content;
       $task->status=$request->status;
       $task->deadline=$request->deadline;
       $task->save();
        return redirect()->route('panel.indexTask')->with(['succes','görev başarıyla eklendi']);

 }
public function indexPage(){

//$tasks = Task::get();

   $user= Auth::user();
    $tasks=$user ->getTasks();


    //$tasks=Task::get();

   return view('panel.tasks.index',compact('tasks'));

}
}


