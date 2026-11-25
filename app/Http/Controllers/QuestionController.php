<?php

namespace App\Http\Controllers;

use App\Helpers\AdminMailHelper;
use App\Helpers\ConfirmationMailHelper;
use App\Http\Requests\StoreQuestionRequest;
use App\Mail\QuestionConfirmation;
use App\Mail\QuestionSubmitted;
use App\Models\QuestionSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class QuestionController extends Controller
{
    public function submit(StoreQuestionRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        try {
            $name = $validatedData['name'];
            $email = $validatedData['email'];
            $phoneNumber = $validatedData['phone_number'];
            $subject = $validatedData['msg_subject'];
            $message = $validatedData['message'];
            $pageType = $validatedData['page_type'];
            $pageName = $validatedData['page_name'];

            // Save to database
            $submission = QuestionSubmission::create([
                'name' => $name,
                'email' => $email,
                'phone_number' => $phoneNumber,
                'subject' => $subject,
                'message' => $message,
                'page_type' => $pageType,
                'page_name' => $pageName,
                'locale' => app()->getLocale(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'gdpr_consent' => true,
                'consent_given_at' => now(),
                'privacy_policy_version' => config('gdpr.privacy_policy_version', '1.0'),
            ]);

            ConfirmationMailHelper::send($email, new QuestionConfirmation($submission));

            AdminMailHelper::send(new QuestionSubmitted($submission));

            return redirect()->back()->with('success', __('messages.question_success'));
        } catch (\Exception $e) {
            Log::error('Error in question form submission: '.$e->getMessage());

            return redirect()->back()->with('error', __('messages.question_error'));
        }
    }
}
