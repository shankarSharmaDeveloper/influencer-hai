<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Models\TemporaryMailSendTemplate;
use App\Models\TemporaryMailSend;
use App\Models\influencer_entry;

class TemporaryMailSendController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = TemporaryMailSendTemplate::latest();

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex gap-2">';
                        $btn .= '<button type="button"
                                class="btn btn-sm btn-primary viewMailBtn"
                                data-bs-toggle="modal"
                                data-bs-target="#viewMailModal"
                                data-id="'.$row->id.'">
                                <i class="bi bi-eye"></i>
                            </button>';

                        $btn .= '<a href="'.route('temporary-mail-send.edit',$row->id).'" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>';

                        $btn .= '<button type="button"
                                class="btn btn-sm btn-success sendMailBtn"
                                data-bs-toggle="modal"
                                data-bs-target="#sendMailModal"
                                data-id="'.$row->id.'">
                                <i class="bi bi-envelope"></i>
                            </button>';
                    return $btn . '</div>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y h:i A');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.temporary_mail_send.index');
    }

    public function show($id)
    {
        $template = TemporaryMailSendTemplate::findOrFail($id);
        return view('admin.temporary_mail_send.show', compact('template'));
    }

    public function create()
    {
        return view('admin.temporary_mail_send.templateSavingForm');
    }

    public function storeTemplate(Request $request)
    {
        $subject = $request->input('subject');
        $content = $request->input('mailcontent');

        $templateCreated = TemporaryMailSendTemplate::create([
            'subject' => $subject,
            'slug' => \Str::slug($subject),
            'content' => $content,
        ]);

        if ($templateCreated) {
            return redirect()->route('temporary-mail-send.index')->with('success', 'Template saved successfully.');
        }

        return redirect()->route('temporary-mail-send.index')->with('error', 'Failed to save template.');
    }

    public function edit($id)
    {
        $template = TemporaryMailSendTemplate::findOrFail($id);
        return view('admin.temporary_mail_send.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $template = TemporaryMailSendTemplate::findOrFail($id);

        $request->validate([
            'subject' => 'required|string|unique:temporary_mail_send_templates,subject|max:255',
            'mailContent' => 'required|string',
        ]);

        $template->subject = $request->input('subject');
        $template->slug = \Str::slug($request->input('subject'));
        $template->content = $request->input('mailContent');
        $template->save();

        return response()->json(['success' => true, 'message' => 'Template updated successfully.'], 200);
    }

    public function temporaryMailImportIndex()
    {
        $templates = TemporaryMailSendTemplate::orderBy('subject')->get();
        return view('admin.temporary_mail_send.import', compact('templates'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'temporary_mail_send_template_id' => 'required|exists:temporary_mail_send_templates,id',
            'file' => 'required|mimes:csv,xlsx,xls',
        ]);

        $rows = Excel::toArray([], $request->file('file'));

        $templateId = $request->temporary_mail_send_template_id;
        $imported = 0;
        $notFound = [];
        $mailsImported = [];

        foreach ($rows[0] as $index => $row) {

            // Skip header
            if ($index == 0) {
                continue;
            }

            $email = trim($row[0]);

            if (!$email) {
                continue;
            }

            $entry = influencer_entry::where('email', $email)->first();

            if (!$entry) {
               $notFound[] = $email;
               continue;
            }

            TemporaryMailSend::create([
                'influencer_entry_id' => $entry->id,
                'email' => $entry->email,
                'temporary_mail_send_template_id' => $templateId,
                'mailing_date' => null,
                'mail_send' => null,
            ]);
            $mailsImported[] = $email;
            $imported += 1;
        }
        return response()->json([
            'success' => true,
            'redirect' => route('temporary-mail-send.temporaryMailImportIndex'),
            'message' => "{$imported} emails imported successfully.",
            'warnings' => $notFound,
            'mailsImported' => $mailsImported,
        ],200);
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:temporary_mail_send_templates,id',
            'email' => 'required|email',
        ]);

        $template = TemporaryMailSendTemplate::findOrFail($request->template_id);

        Mail::html($template->content, function ($message) use ($request, $template) {
            $message->to($request->email)
                    ->subject($template->subject);
        });

        return response()->json([
            'status' => true,
            'message' => 'Mail sent successfully.'
        ]);
    }
}
