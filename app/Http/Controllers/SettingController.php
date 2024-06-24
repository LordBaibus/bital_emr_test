<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        
        return view('settings', compact('settings'));
    }

    public function saveSettings(Request $request, Setting $settings)
    {
        $data = $request->validate([
            'stamp_information' => 'required',
            'logo1_image' => ['required', File::image()->max(16 * 1024)],
            'logo2_image' => ['required', File::image()->max(16 * 1024)],
            'header_report' => 'required'
        ]);

        $data['stamp_information'] = json_decode($data['stamp_information'], true);
        $data['header_report'] = json_decode($data['header_report'], true);

        if (array_key_exists('logo1_image', $data)) {
            $path = $data['logo1_image']->getRealPath();
            $mimeType = $data['logo1_image']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $data['logo1_image'] = 'data:'.$mimeType.';base64,'.$base64;
        }
        if (array_key_exists('logo2_image', $data)) {
            $path = $data['logo2_image']->getRealPath();
            $mimeType = $data['logo2_image']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $data['logo2_image'] = 'data:'.$mimeType.';base64,'.$base64;
        }

        $settings->update($data);

        return back()->with('status', 'saved');
    }
}
