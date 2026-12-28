<?php

namespace App\Http\Controllers;

use App\LoginPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoginPageController extends Controller
{
    private const FILES = ['background', 'logo', 'car', 'gif', 'otp', 'company',
        'role_banner', 'role_admin', 'role_sales', 'role_service', 'role_spare', 'role_account'];

    public function edit()
    {
        if (!session('adminId')) return redirect()->route('login.form');
        return view('pages.login_page', ['page' => LoginPage::settings()]);
    }

    public function update(Request $request)
    {
        abort_unless(session('adminId'), 403);
        $rules = [
            'company_title' => 'required|string|max:50',
            'company_note' => 'required|string|max:120',
            'animation' => 'required|in:car,gif,off',
            'start_year' => 'required|digits:4', 'end_year' => 'required|digits:4',
            'phone' => 'required|regex:/^\+?[1-9][0-9]{6,14}$/',
            'whatsapp' => 'required|regex:/^\+?[1-9][0-9]{6,14}$/',
            'email' => 'required|email|max:150', 'website' => 'nullable|url:http,https|max:255',
        ];
        foreach (['heading','call_label','email_label','chat_label','brand','credit','copyright','otp_title','otp_note'] as $key) {
            $rules[$key] = 'required|string|max:'.(str_ends_with($key, '_label') ? 30 : 160);
        }
        foreach (self::FILES as $slot) {
            $rules[$slot] = 'nullable|image|max:5120|mimes:'.($slot === 'gif' ? 'gif' : 'jpg,jpeg,png,webp,gif');
        }
        $data = $request->validate($rules);
        DB::transaction(function () use ($request, $data) {
            $table = DB::table('login_page_settings');
            (clone $table)->where('slot','settings')->lockForUpdate()->first();
            $images = LoginPage::settings()['images'];
            foreach (self::FILES as $slot) {
                unset($data[$slot]);
                $file = $request->file($slot);
                if (!$file && !$request->boolean('reset_'.$slot)) continue;
                (clone $table)->where('slot', $slot)->delete();
                unset($images[$slot]);
                if (!$file) continue;
                $bytes = $file->get();
                $images[$slot] = ['hash' => hash('sha256', $bytes), 'mime' => $file->getMimeType()];
                // Keep each statement below the local MySQL packet limit.
                foreach (str_split($bytes, 262144) as $part => $payload) {
                    (clone $table)->insert(compact('slot','part','payload'));
                }
            }
            if ($data['animation'] === 'gif' && empty($images['gif'])) {
                throw ValidationException::withMessages(['gif' => 'Upload a GIF or select a different animation.']);
            }
            $data['images'] = $images;
            $table->updateOrInsert(['slot'=>'settings','part'=>0], ['payload'=>json_encode($data, JSON_THROW_ON_ERROR)]);
        });
        return redirect()->route('login.page')->with('saved', 'Login settings saved for both panels.');
    }
}
