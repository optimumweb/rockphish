<?php

namespace App\Http\Controllers;

use App\Models\Email;
use Illuminate\Http\Request;

class PhishController extends Controller
{
    public function opened(Request $request, Email $email)
    {
        $email->open();

        return response('');
    }

    public function hooked(Request $request, Email $email)
    {
        $email->hook();

        // Build the URL the login form submits to, honouring the campaign's
        // optional custom domain exactly like the tracking links do.
        $domain = $email->campaign->domain;

        $submitUrl = $domain
            ? route('phish.submitted', ['email' => $email, 'domain' => $domain])
            : route('phish.default.submitted', ['email' => $email]);

        return view('phish.login', compact('email', 'submitUrl'));
    }

    /**
     * Handle submission of the simulated login form.
     *
     * We deliberately do NOT read, validate, log, or store any of the posted
     * credentials. The only thing recorded is that this target was willing to
     * submit the form — which is the entire point of the awareness test. After
     * recording, the target is shown the educational "you've been phished" page.
     */
    public function submitted(Request $request, Email $email)
    {
        $email->submit();

        return view('phish.hooked', compact('email'));
    }
}
