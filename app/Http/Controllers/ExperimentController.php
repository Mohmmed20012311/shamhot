<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ExperimentController extends Controller
{
    
    public function view()
    {
        $experiments=DB::table('experiments')->where('active','=',1 )->where('main', '=', 1)->limit(6)->get();
        // $id=[];
        foreach ($experiments as $experiment){
            $image=$experiment->image;
            $sourcePath = storage_path('app/public/image/experiments/') . basename($experiment->image);
            $experimentDir = public_path('image/experiments');
            $experimentPath = $experimentDir . '/' . basename($experiment->image);

            // إنشاء المجلد إذا لم يكن موجوداً
            if (!File::exists($experimentDir)) {
                File::makeDirectory($experimentDir, 0755, true, true);
            }

            // نسخ الملف إذا كان موجوداً في المصدر وغير موجود في الهدف
            if (File::exists($sourcePath) && !File::exists($experimentPath)) {
                File::copy($sourcePath, $experimentPath);
            }
        }
        // dd($experimentPath);
        return view('welcome', compact('experiments'));
}
public function mainViews()
{
    $experiments=DB::table('experiments')->where('active','=',1 )->where('main', '=', 1)->limit(6)->get();
    // $id=[];
    foreach ($experiments as $experiment){
        $image=$experiment->image;
        $sourcePath = storage_path('app/public/image/experiments/') . basename($experiment->image);
        $experimentDir = public_path('image/experiments');
        $experimentPath = $experimentDir . '/' . basename($experiment->image);

        // إنشاء المجلد إذا لم يكن موجوداً
        if (!File::exists($experimentDir)) {
            File::makeDirectory($experimentDir, 0755, true, true);
        }

        // نسخ الملف إذا كان موجوداً في المصدر وغير موجود في الهدف
        if (File::exists($sourcePath) && !File::exists($experimentPath)) {
            File::copy($sourcePath, $experimentPath);
        }
    }
    // dd($experimentPath);
    return view('experiment', compact('experiments'));
}

}
