<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ImageController extends Controller
{
    /**
     * Store an image in storage.
     */
    public function imageUpload(Request $request): JsonResponse
    {
        // Define as origens aceitas
        $acceptedOrigins = ["http://localhost", env('APP_URL')];

        // Verifica a origem da requisição
        if ($request->hasHeader('Origin') && !in_array($request->header('Origin'), $acceptedOrigins)) {
            return response()->json(['error' => 'Origin Denied'], 403);
        }

        // Valida a imagem carregada
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpg,jpeg,png,gif|max:8192',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->first(),
            ], 422);
        }

        // Calcular o hash da imagem
        $image = $request->file('file');
        $imageHash = hash_file('sha256', $image->getRealPath());

        // Verifica se a imagem já foi carregada anteriormente
        $existingImage = Image::where('hash', $imageHash)->first();

        if ($existingImage) {
            // Se a imagem já existe, retorna a URL da imagem existente
            $url = Storage::url($existingImage->path);
            return response()->json(['location' => asset($url)]);
        }

        // Caso contrário, salva a nova imagem
        $path = $image->store('images/tiny-images', 'public');

        // Criar uma nova entrada no banco de dados para a imagem
        $newImage = new Image();
        $newImage->path = $path;
        $newImage->hash = $imageHash;
        $newImage->save();

        $url = Storage::url($path);

        return response()->json(['location' => asset($url)]);
    }

    public function deleteUnusedImages()
    {
        $unusedImages = Image::doesntHave('news')->get();
        dd($unusedImages);
        foreach ($unusedImages as $image) {
            if (Storage::exists($image->path)) {
                Storage::delete($image->path);
            }
            $image->delete();
        }

        return response()->json(['message' => 'Imagens não utilizadas removidas.']);
    }
}
