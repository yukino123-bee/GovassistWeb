<?php

use App\Models\UserInquiry;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('inquiry.{inquiryId}', function ($user, $inquiryId) {
    if ($user->isFacilitator()) {
        return true;
    }

    $inquiry = UserInquiry::find($inquiryId);

    return $inquiry && (int) $inquiry->user_id === (int) $user->id;
});

Broadcast::channel('facilitator.inquiries', function ($user) {
    return $user->isFacilitator();
});
