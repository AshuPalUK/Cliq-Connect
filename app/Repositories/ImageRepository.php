<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ImageRepository
{
    public function deletePhoto($request)
    {
        $user_id = Auth::user()->id;
        $media = Media::where(['model_id' => $user_id, 'id' => $request->file_id])->delete();
        return $media;
    }
}
