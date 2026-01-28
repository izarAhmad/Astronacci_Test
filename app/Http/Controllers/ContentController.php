<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ContentController extends Controller
{
    public function articles()
    {
        $user = auth()->user();

        $limit = match ($user->membership_type) {
            'A' => 3,
            'B' => 10,
            'C' => Article::count(),
            default => 0
        };

        $articles = Article::limit($limit)->get();
            $articles = Article::paginate(10);
    

        return view('articles', compact('articles', 'limit'));
    }

    public function videos()
    {
        $user = auth()->user();

        // Limit membership
        $limit = match ($user->membership_type) {
            'A' => 3,
            'B' => 10,
            'C' => Video::count(),
            default => 0,
        };

        // Ambil semua video, paginate 5 per halaman
        $videos = Video::paginate(10);

        // Ubah URL YouTube menjadi embed
        $videos->getCollection()->transform(function($video) {
            if (Str::contains($video->url, 'youtu')) {
                if (preg_match('/youtu\.be\/([^\?\/]+)/', $video->url, $matches)) {
                    $id = $matches[1];
                } elseif (preg_match('/v=([^\&]+)/', $video->url, $matches)) {
                    $id = $matches[1];
                } else {
                    $id = null;
                }

                if ($id) {
                    $video->url = "https://www.youtube.com/embed/$id";
                }
            }
            return $video;
        });

        // Batasi video sesuai limit membership
        $videos->setCollection($videos->getCollection()->take($limit));

        return view('videos', compact('videos', 'limit'));
    }

}
