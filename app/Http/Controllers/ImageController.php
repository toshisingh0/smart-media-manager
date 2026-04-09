<?php

namespace App\Http\Controllers;
use App\Models\Image as ImageModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;


class ImageController extends Controller
{

    public function index()
    {
        $images = ImageModel::latest()->get();

        return view('welcome', compact('images'));
    }

  public function upload(Request $request)
    {
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $file = $request->file('image');

    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

    $originalPath = "images/original/$filename";
    $thumbPath    = "images/thumbnail/$filename";
    $mediumPath   = "images/medium/$filename";

    // ImageModel::create([
    // 'original' => $originalPath,
    // 'thumbnail' => $thumbPath,
    // 'medium' => $mediumPath,
    //  ]);

    $file->storeAs('images/original', $filename, 'public');

    $thumbnail = Image::make($file)
        ->fit(150, 150) 
        ->encode(null, 75);

    Storage::disk('public')->put($thumbPath, $thumbnail);

    $medium = Image::make($file)
        ->resize(400, null, function ($constraint) {
            $constraint->aspectRatio();
        })
        ->encode(null, 80);

    Storage::disk('public')->put($mediumPath, $medium);
    ImageModel::create([
        'original' => $originalPath,
        'thumbnail' => $thumbPath,
        'medium' => $mediumPath,
    ]);

    return redirect()->back()->with('success', 'Image uploaded successfully');

  }

  public function cropFromOriginal(Request $request)
  {
    $request->validate([
        'path' => 'required|string'
    ]);

    $path = $request->path;

    if (!Storage::disk('public')->exists($path)) {
        return response()->json([
            'message' => 'Image not found'
        ], 404);
    }

    $imagePath = Storage::disk('public')->path($path);
    $image = Image::make($imagePath);

    $width  = $image->width();
    $height = $image->height();

    $size = min($width, $height);

    $image->crop(
        $size,
        $size,
        ($width - $size) / 2,
        ($height - $size) / 2
    );

    $thumb = clone $image;
    $thumb->resize(150, 150)->encode(null, 75);

    $thumbPath = str_replace('original', 'thumbnail', $path);
    Storage::disk('public')->put($thumbPath, $thumb);

    $medium = clone $image;
    $medium->resize(400, 400)->encode(null, 80);

    $mediumPath = str_replace('original', 'medium', $path);
    Storage::disk('public')->put($mediumPath, $medium);

    return response()->json([
        'message' => 'Center cropped successfully',
        'thumbnail' => $thumbPath,
        'medium' => $mediumPath
    ]);
  }

  public function delete($id)
  {
    $image = ImageModel::findOrFail($id);

    Storage::disk('public')->delete([
        $image->original,
        $image->thumbnail,
        $image->medium
    ]);

    $image->delete();

    return back()->with('success', 'Deleted successfully');
   }
}