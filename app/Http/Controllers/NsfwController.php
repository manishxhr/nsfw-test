<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class NsfwController extends Controller
{
    public function index(){
        return view('home');
    }

    public function apidetect(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Image validation failed',
                'error' => $validator->errors()
            ], 422);
        }

        // Get image file
        $image = $request->file('image');

        // ✅ Load API keys from .env
        $apiuser = 315117496;
        $apisecret = 'RmGQMZr4FoP9nnvzvMpJ4jqWJ2mSnrrd';

        try {
            // ✅ Send image to Sightengine
            // $response = Http::attach(
            //     'media',
            //     fopen($image->getRealPath(), 'r'),
            //     $image->getClientOriginalName()
            // )->post('https://api.sightengine.com/1.0/check.json', [
            //     'models' => 'nudity-2.0,wad,offensive',
            //     'api_user' => $apiuser,
            //     'api_secret' => $apisecret,
            // ]);

              $response = Http::attach(
                    'media', 
                    fopen($image->getRealPath(), 'r'), $image->getClientOriginalName()
                )->post('https://api.sightengine.com/1.0/check.json', [
                    'models' => 'nudity-2.0',
                    'api_user' => $apiuser,
                    'api_secret' => $apisecret,
                ]);


            if ($response->failed()) {
                Log::error('NSFW provider error', ['body' => $response->body()]);
                return response()->json([
                    'status' => 0,
                    'message' => 'External NSFW provider error',
                    'provider_body' => $response->body()
                ], 502);
            }

            // ✅ Success
            return response()->json([
                'status' => 1,
                'provider' => 'sightengine',
                'result' => $response->json()
            ], 200);

        } catch (\Throwable $e) {
            Log::error('NSFW detect failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 0,
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }


     public function detect(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Image validation failed',
                'error' => $validator->errors()
            ], 422);
        }

        // Get image file
        $image = $request->file('image');

        // ✅ Load API keys from .env
        $apiuser = 315117496;
        $apisecret = 'RmGQMZr4FoP9nnvzvMpJ4jqWJ2mSnrrd';

        try {
              $response = Http::attach(
                    'media', 
                    fopen($image->getRealPath(), 'r'), $image->getClientOriginalName()
                )->post('https://api.sightengine.com/1.0/check.json', [
                    'models' => 'nudity-2.0',
                    'api_user' => $apiuser,
                    'api_secret' => $apisecret,
                ]);


            if ($response->failed()) {
                Log::error('NSFW provider error', ['body' => $response->body()]);
                return response()->json([
                    'status' => 0,
                    'message' => 'External NSFW provider error',
                    'provider_body' => $response->body()
                ], 502);
            }


             $result = $response->json();
             $nudity = $result['nudity'];

              // Calculate NSFW score (1 - none)
        $nsfwScore = 1 - ($nudity['none'] ?? 0);

        // Optional: extract category scores
        $categories = [
            'sexual_activity' => $nudity['sexual_activity'] ?? 0,
            'sexual_display' => $nudity['sexual_display'] ?? 0,
            'erotica' => $nudity['erotica'] ?? 0,
            'suggestive' => $nudity['suggestive'] ?? 0,
        ];


            // ✅ Success
        return response()->json([
            'status' => 1,
            'provider' => 'sightengine',
            'nsfw_score' => $nsfwScore,
            'categories' => $categories
        ], 200);

          

        } catch (\Throwable $e) {
            Log::error('NSFW detect failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 0,
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
