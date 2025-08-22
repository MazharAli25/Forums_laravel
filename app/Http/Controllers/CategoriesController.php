<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Thread;

class CategoriesController extends Controller
{
   public function categories(Categories $categories){
      $categories = Categories::get();
      return view('index', compact('categories'));
   }
   
   public function threadlist($id){
      $cat_data = Categories::get()->where('cats_id', $id)->first();
      $threads = Thread::where('thread_category_id', $id)->get();
      return view('threadlist', compact('cat_data', 'threads'));
   }

   public function homecat(Categories $categories){
      $categories= Categories::get();
      // dd($cats);
      return view('layouts.mainlayout', compact('categories')); 
   }

   // public function 
}
