<?php

namespace App\Http\Controllers\Artical;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ArticalControl extends Controller
{
    public function view($id)
    {
        $comments = DB::table('reviews')
        ->select('reviews.*', 'users.name')
        ->join('users', 'reviews.user_id', '=', 'users.id')
        ->where('reviews.artical_id', 1)
        ->get();        // 1. الحصول على بيانات المقال
        $article = DB::table('articals')
            ->where('id', $id)
            ->first();

        if (!$article) {
            abort(404);
        }

        // 2. معالجة الصور إذا لزم الأمر
        $this->processArticleImage();

        // 3. الحصول على العناوين والأوصاف
        $headers = DB::table('artical_headers')
            ->where('artical_id', $id)
            ->get();

        $sections = [];
        foreach ($headers as $header) {
            $descriptions = DB::table('descriptions')
                ->where('artical_header_id', $header->id)
                ->get();

            $section = [

                'header_id' => $header->id,
                'header' => $header->name,
                'descriptions' => $descriptions->map(function ($desc) {
                    return [
                        'text' => $desc->descriptions,
                        'image' => $desc->image ? $this->getImageUrl($desc->image) : null
                    ];
                })->toArray()
            ];

            $sections[] = $section;
        }

        // 4. إعداد هيكل البيانات
        $articleData = [
            'id' => $id,
            'title' => $article->name,
            'author' => $article->published_by,
            'sections' => $sections,
            'comments'=>$comments->toArray()
        ];
        // dd($articleData);

        return view('art', compact('articleData'));
    }

    /**
     * معالجة صورة المقال (نسخ من التخزين إلى المجلد العام إذا لزم الأمر)
     */
    protected function processArticleImage()
    {
        $description = DB::table('descriptions')->find(9);

        if (!$description || empty($description->image)) {
            return;
        }

        $sourcePath = storage_path('app/public/image/artical/') . basename($description->image);
        $destinationDir = public_path('image/artical');
        $destinationPath = $destinationDir . '/' . basename($description->image);

        // إنشاء المجلد إذا لم يكن موجوداً
        if (!File::exists($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true, true);
        }

        // نسخ الملف إذا كان موجوداً في المصدر وغير موجود في الهدف
        if (File::exists($sourcePath) && !File::exists($destinationPath)) {
            File::copy($sourcePath, $destinationPath);
        }
    }

    /**
     * الحصول على رابط كامل لمسار الصورة
     */
    protected function getImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }

        // التحقق من وجود الصورة في المجلد العام
        $publicPath = 'image/artical/' . basename($imagePath);
        if (File::exists(public_path($publicPath))) {
            return asset($publicPath);
        }

        // الرجوع إلى مسار التخزين
        return Storage::exists('public/image/artical/' . basename($imagePath))
            ? Storage::url('image/artical/' . basename($imagePath))
            : asset('images/default-article.jpg');
    }
}
