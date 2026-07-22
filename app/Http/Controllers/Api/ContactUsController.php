<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use App\Models\ContactUs;
use App\Mail\ContactUsMail;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{
    public function contactUsStore(Request $request){
        $validator = Validator::make($request->all(), [
        'name'    => 'required|string|max:255',
        'website' => 'required|string|max:255',
        'phone'   => 'required|string|max:20',
        'email'   => 'required|email',
        'message' => 'required|string',
        'g-recaptcha-response' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    $captchaResponse = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => '6LdjykcsAAAAAKUUE3E4-PlS4bnbDfLCM38F0SNG',
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

    $captchaResult = $captchaResponse->json();

    if (!isset($captchaResult['success']) || $captchaResult['success'] !== true) {
            return response()->json([
                'status'  => false,
                'message' => 'Captcha verification failed'
            ], 422);
        }

    $contact = ContactUs::create($validator->validated());

    // Mail::to('sales@influencerhai.com')->send(new ContactUsMail($validator->validated()));

    $data = $request->all();
    // echo '<pre>';
    // print_r($data);
    // exit;
    // Mail::send('emails.contact_us', ['data' => $data], function ($message) use($data){
    //         $message->to('sales@influencerhai.com');
    //         $message->subject('New Contact Us Request');
    //         $message->from('webadmin@influencerhai.com', 'InfluencerHai');
    //     });

    // $htmlMessage = "
    //     <h3>New Contact Request</h3>
    //     <p><strong>Name:</strong> {$data['name']}</p>
    //     <p><strong>Email:</strong> {$data['email']}</p>
    //     <p><strong>Message:</strong> {$data['message']}</p>
    // ";

    // Mail::send([], [], function ($message) use ($htmlMessage) {
    //     $message->to('sales@influencerhai.com');
    //     $message->subject('New Contact Us Request');
    //     $message->from('webadmin@influencerhai.com', 'InfluencerHai');

    //     // IMPORTANT: send HTML without blade
    //     $message->setBody($htmlMessage, 'text/html');
    // });

    return response()->json([
        'status' => true,
        'message' => 'Your request has been submitted successfully.',
        'data' => $contact
    ], 201);
    }
}
