<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Facades\File;
// use App\Models\Description; // يفضل استخدام Eloquent بدلاً من DB facade

// class test extends Controller // يفضل استخدام TestController بدلاً من test
// {
//     public function index()
//     {
//         // استخدم Eloquent بدلاً من Query Builder مباشرة
//         $description = Description::find(9);

//         // المسارات الصحيحة
//         $sourcePath = storage_path('app/public/image/artical/') . basename($description->image);
//         $destinationDir = public_path('image/artical');
//         $destinationPath = $destinationDir . '/' . basename($description->image);

//         // إنشاء المجلد إذا لم يكن موجوداً
//         if (!File::exists($destinationDir)) {
//             File::makeDirectory($destinationDir, 0755, true);
//         }

//         // التحقق من وجود الملف المصدر قبل النسخ
//         if (File::exists($sourcePath)) {
//             File::copy($sourcePath, $destinationPath);

//             // تحديث المسار في قاعدة البيانات إذا لزم الأمر
//             // $description->update(['image' => 'image/artical/'.basename($description->image)]);

//             return view('test', [
//                 'imagePath' => 'image/artical/' . basename($description->image),
//                 'message' => 'Image moved successfully'
//             ]);
//         }

//     }
// }
