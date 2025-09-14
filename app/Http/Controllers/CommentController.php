<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function add(Request $request){
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'artical_id' => 'required|integer',
            'user_id' => 'required|integer',
            'comment' => 'required|string|max:1000',
            'review' => 'required|integer|between:1,5'
        ]);

        // إدخال البيانات في قاعدة البيانات
        DB::insert('INSERT INTO reviews (artical_id, user_id, comment, value) VALUES (?, ?, ?, ?)', [
            $validated['artical_id'],
            $validated['user_id'],
            $validated['comment'],
            $validated['review']
        ]);

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->back()->with('success', 'تم إضافة تعليقك بنجاح!');
    }

    public function get(Request $request){
        dd($request);
    }
}
