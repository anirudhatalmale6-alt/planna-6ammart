<?php

namespace App\Http\Controllers\Planner;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Planner;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegister(): \Illuminate\View\View
    {
        $socialContext = session('planner_social_auth');
        return view('auth.planner-register', compact('socialContext'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:planners,email',
            'phone' => 'required|string|max:30|unique:planners,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $planner = Planner::create([
            'f_name' => $validated['f_name'],
            'l_name' => $validated['l_name'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'status' => true,
            'is_logged_in' => true,
            'is_email_verified' => true,
        ]);

        $this->loginPlanner($planner);

        return redirect()->route('planner.profile.onboarding');
    }

    public function prepareSocial(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'medium' => 'required|in:google,facebook',
            'token' => 'required|string',
            'unique_id' => 'required|string',
            'email' => 'nullable|email',
            'intent' => 'required|in:login,register',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Invalid social auth payload.'], 422);
        }

        if (!$this->isProviderEnabled($request->medium)) {
            return response()->json(['message' => ucfirst($request->medium) . ' login is not enabled.'], 403);
        }

        $socialData = $this->verifySocialPayload($request);
        if (!$socialData['success']) {
            return response()->json(['message' => $socialData['message']], 403);
        }

        $providerData = $socialData['data'];
        $planner = Planner::where('email', $providerData['email'])
            ->orWhere(function ($query) use ($providerData, $request) {
                $query->where('social_id', $providerData['social_id'])
                    ->where('login_medium', $request->medium);
            })
            ->first();

        if ($request->intent === 'login' && $planner) {
            if (!$planner->status) {
                return response()->json(['message' => 'Planner account is inactive.'], 403);
            }

            if (!$planner->social_id) {
                $planner->social_id = $providerData['social_id'];
                $planner->login_medium = $request->medium;
                $planner->is_email_verified = true;
                $planner->save();
            }

            $this->loginPlanner($planner);

            return response()->json(['redirect_url' => route('planner.dashboard')]);
        }

        if ($request->intent === 'register' && $planner) {
            return response()->json(['message' => 'A planner account already exists with this email. Use social sign in instead.'], 409);
        }

        session([
            'planner_social_auth' => [
                'medium' => $request->medium,
                'email' => $providerData['email'],
                'f_name' => $providerData['f_name'],
                'l_name' => $providerData['l_name'],
                'social_id' => $providerData['social_id'],
            ],
        ]);

        return response()->json(['redirect_url' => route('planner.register')]);
    }

    public function completeSocialRegister(Request $request): JsonResponse
    {
        $socialContext = session('planner_social_auth');
        if (!$socialContext) {
            return response()->json(['message' => 'Social signup session expired. Try again.'], 419);
        }

        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|max:30|unique:planners,phone',
            'company_name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $validated = $validator->validated();

        $planner = Planner::create([
            'f_name' => $socialContext['f_name'],
            'l_name' => $socialContext['l_name'],
            'company_name' => $validated['company_name'] ?? null,
            'email' => $socialContext['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($socialContext['social_id']),
            'login_medium' => $socialContext['medium'],
            'social_id' => $socialContext['social_id'],
            'status' => true,
            'is_logged_in' => true,
            'is_email_verified' => true,
        ]);

        session()->forget('planner_social_auth');
        $this->loginPlanner($planner);

        return response()->json(['redirect_url' => route('planner.profile.onboarding')]);
    }

    private function isProviderEnabled(string $provider): bool
    {
        if (!(bool) Helpers::get_business_settings('social_login_status')) {
            return false;
        }

        return (bool) Helpers::get_business_settings($provider . '_login_status');
    }

    private function verifySocialPayload(Request $request): array
    {
        $client = new Client();

        try {
            if ($request->medium === 'google') {
                $response = $client->request('GET', 'https://www.googleapis.com/oauth2/v3/tokeninfo?id_token=' . $request->token);
                $data = json_decode($response->getBody()->getContents(), true);

                if (($request->email && $request->email !== ($data['email'] ?? null)) || empty($data['email']) || empty($data['sub'])) {
                    return ['success' => false, 'message' => 'Google account verification failed.'];
                }

                $nameParts = explode(' ', trim($data['name'] ?? ''));
                return [
                    'success' => true,
                    'data' => [
                        'email' => $data['email'],
                        'f_name' => count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 0, -1)) : ($nameParts[0] ?? 'Planner'),
                        'l_name' => count($nameParts) > 1 ? end($nameParts) : '',
                        'social_id' => $data['sub'],
                    ],
                ];
            }

            $response = $client->request('GET', 'https://graph.facebook.com/' . $request->unique_id . '?access_token=' . $request->token . '&&fields=name,email');
            $data = json_decode($response->getBody()->getContents(), true);

            if (($request->email && $request->email !== ($data['email'] ?? null)) || empty($data['email']) || empty($data['id'])) {
                return ['success' => false, 'message' => 'Facebook account verification failed.'];
            }

            $nameParts = explode(' ', trim($data['name'] ?? ''));
            return [
                'success' => true,
                'data' => [
                    'email' => $data['email'],
                    'f_name' => count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 0, -1)) : ($nameParts[0] ?? 'Planner'),
                    'l_name' => count($nameParts) > 1 ? end($nameParts) : '',
                    'social_id' => $data['id'],
                ],
            ];
        } catch (\Throwable $exception) {
            return ['success' => false, 'message' => 'Unable to verify social account.'];
        }
    }

    private function loginPlanner(Planner $planner): void
    {
        auth('planner')->loginUsingId($planner->id);
        $planner->login_remember_token = $planner->login_remember_token ?: str()->random(60);
        $planner->is_logged_in = true;
        $planner->last_logged_in_at = now();
        $planner->save();
        session(['login_remember_token' => $planner->login_remember_token]);
    }
}