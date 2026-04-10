<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Http\Resources\EnquiryResource;
use App\Models\Enquiry;
use App\Notifications\NewEnquiryNotification;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request)
    {
        $enquiry = Enquiry::create([
            ...$request->validated(),
            'ip_address' => $request->ip(),
        ]);

        // Notify all admin users
        $admins = User::all();
        Notification::send($admins, new NewEnquiryNotification($enquiry));

        return response()->json(['message' => 'Message sent successfully.'], 201);
    }

    public function index()
    {
        return EnquiryResource::collection(
            Enquiry::latest()->paginate(20)
        );
    }

    public function show(Enquiry $enquiry)
    {
        return new EnquiryResource($enquiry);
    }

    public function markRead(Enquiry $enquiry)
    {
        $enquiry->update(['is_read' => true]);
        return new EnquiryResource($enquiry);
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
