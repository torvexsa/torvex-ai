<?php

namespace App\Http\Controllers;

use App\Models\DemoRequest;
use App\Models\Environment;
use App\Models\Incident;
use App\Models\NewsletterSubscriber;
use App\Models\Service;
use App\Models\Team;
use App\Rules\Turnstile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $services = Service::with(['team', 'environment'])
            ->orderBy('id')
            ->take(4)
            ->get();

        $incidents = Incident::with(['service', 'environment', 'assignee'])
            ->orderByDesc('detected_at')
            ->take(3)
            ->get();

        $stats = [
            'services' => Service::count(),
            'incidents' => Incident::count(),
            'environments' => Environment::count(),
            'teams' => Team::count(),
        ];

        return view('landing.index', compact('services', 'incidents', 'stats'));
    }

    public function storeDemoRequest(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:140'],
            'role' => ['nullable', 'string', 'max:100'],
            'plan_interest' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:1200'],
            'cf-turnstile-response' => [new Turnstile()],
        ]);

        unset($validated['cf-turnstile-response']);
        $demo = DemoRequest::create($validated);

        if (! app()->runningUnitTests()) {
            try {
                Mail::raw(
                    "New Torvexsa Demo Request\n\nName: {$demo->name}\nEmail: {$demo->email}\nCompany: {$demo->company}\nPlan: {$demo->plan_interest}\nMessage: {$demo->message}",
                    function ($mail) use ($demo) {
                        $mail->to(config('mail.from.address', 'support@torvexsa.net'))
                            ->replyTo($demo->email, $demo->name)
                            ->subject("Torvexsa Demo Request: {$demo->name}");
                    }
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your Torvexsa demo request has been recorded. Our team will reach out within 24 hours.',
            ]);
        }

        return back()->with('demo_success', 'Thank you! Your Torvexsa demo request has been recorded.');
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'cf-turnstile-response' => [new Turnstile()],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['source' => 'landing_footer']
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Subscribed! You will receive Torvexsa reliability & AIOps updates.',
            ]);
        }

        return back()->with('newsletter_success', 'Subscribed to Torvexsa updates.');
    }
}
