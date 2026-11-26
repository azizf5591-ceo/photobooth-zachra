<?php

namespace App\Http\Controllers;

use App\Models\PhotoboothSession;
use App\Models\StudioSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BoothController extends Controller
{
    public function index()
    {
        $settings = StudioSetting::firstOrCreate(
            ['id' => 1],
            ['studio_name' => 'Studio by Zachra']
        );

        $recentSessions = PhotoboothSession::latest()->take(10)->get();

        return view('booth', compact('settings', 'recentSessions'));
    }

    public function storeSession(Request $request)
    {
        $request->validate([
            'session_code'   => 'nullable|string|max:50',
            'frame_name'     => 'required|string|max:100',
            'total_shots'    => 'required|integer|min:1|max:10',
            'price'          => 'required|integer|min:0',
            'payment_method' => 'nullable|string|max:50',
            'full_frame'     => 'required|image|mimes:png,jpg,jpeg|max:15360',
            'gif_file'       => 'nullable|file|mimes:gif,webp,mp4|max:20480',
            'single_photos.*'=> 'nullable|image|mimes:png,jpg,jpeg|max:10240',
        ]);

        $code = $request->input('session_code')
            ?: 'SB-' . strtoupper(Str::random(4));

        $folder = "sessions/{$code}";

        // 1. Simpan Full Frame
        $fullFramePath = $request->file('full_frame')
            ->storeAs($folder, 'fullframe.png', 'public');

        // 2. Simpan GIF (jika ada)
        $gifPath = null;
        if ($request->hasFile('gif_file')) {
            $ext = $request->file('gif_file')->getClientOriginalExtension() ?: 'gif';
            $gifPath = $request->file('gif_file')
                ->storeAs($folder, "animasi.{$ext}", 'public');
        }

        // 3. Simpan Foto Satuan
        $singlePaths = [];
        if ($request->hasFile('single_photos')) {
            foreach ($request->file('single_photos') as $idx => $photo) {
                $num = $idx + 1;
                $path = $photo->storeAs($folder, "pose-{$num}.jpg", 'public');
                $singlePaths[] = Storage::url($path);
            }
        }

        $session = PhotoboothSession::updateOrCreate(
            ['session_code' => $code],
            [
                'frame_name'         => $request->input('frame_name'),
                'total_shots'        => $request->input('total_shots'),
                'price'              => $request->input('price'),
                'payment_method'     => $request->input('payment_method', 'qris'),
                'full_frame_path'    => Storage::url($fullFramePath),
                'gif_path'           => $gifPath ? Storage::url($gifPath) : null,
                'single_photos_json' => $singlePaths,
            ]
        );

        return response()->json([
            'success'      => true,
            'session_code' => $session->session_code,
            'portal_url'   => route('portal.show', ['code' => $session->session_code]),
            'session'      => $session,
        ]);
    }

    public function showPortal(string $code)
    {
        $session = PhotoboothSession::where('session_code', $code)->firstOrFail();
        $settings = StudioSetting::first();

        return view('portal', compact('session', 'settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'studio_name' => 'required|string|max:100',
            'custom_qris' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $settings = StudioSetting::firstOrCreate(['id' => 1]);
        $settings->studio_name = $request->input('studio_name');

        if ($request->hasFile('custom_qris')) {
            $path = $request->file('custom_qris')->storeAs('studio', 'qris.png', 'public');
            $settings->custom_qris_path = Storage::url($path);
        }

        $settings->save();

        return response()->json([
            'success'  => true,
            'settings' => $settings,
        ]);
    }
}