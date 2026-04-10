<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function public()
    {
        $settings = Setting::whereIn('group', ['contact', 'social', 'hours', 'general'])
            ->get()
            ->keyBy('key')
            ->map(fn($s) => $s->value);

        return response()->json($settings);
    }

    public function index()
    {
        $settings = Setting::all()
            ->groupBy('group')
            ->map(fn($group) => $group->keyBy('key')->map(fn($s) => $s->value));

        return response()->json($settings);
    }

    public function update(Request $request)
    {
        // Map keys to their groups so group is preserved on update
        $groupMap = [
            'site_name' => 'general', 'site_tagline' => 'general', 'site_email' => 'general',
            'contact_email' => 'contact', 'contact_phone' => 'contact',
            'whatsapp_number' => 'contact', 'contact_address' => 'contact',
            'facebook_url' => 'social', 'twitter_url' => 'social', 'linkedin_url' => 'social',
            'instagram_url' => 'social', 'youtube_url' => 'social',
            'hours_weekdays' => 'hours', 'hours_saturday' => 'hours', 'hours_sunday' => 'hours',
        ];

        foreach ($request->all() as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $groupMap[$key] ?? 'general']
            );
        }

        return response()->json(['message' => 'Settings saved.']);
    }
}
