<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Candidature;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function scan(string $token)
    {
        $session = TrainingSession::with('training')
            ->where('qr_token', $token)
            ->first();

        if (!$session) {
            return response()->view('attendance.error', [
                'message' => __('This QR code is invalid or has expired.'),
            ], 404);
        }

        // Always show CIN form (pre-filled for logged-in users)
        $prefilledCin = null;
        if (Auth::check()) {
            $candidature = Auth::user()->candidature;
            $prefilledCin = $candidature?->cin;
        }

        return view('attendance.scan', compact('session', 'token', 'prefilledCin'));
    }

    public function confirm(Request $request, string $token)
    {
        $session = TrainingSession::with('training')
            ->where('qr_token', $token)
            ->first();

        if (!$session) {
            return response()->view('attendance.error', [
                'message' => __('This QR code is invalid or has expired.'),
            ], 404);
        }

        $request->validate([
            'cin' => 'required|string',
        ]);

        $candidature = Candidature::where('cin', $request->cin)->first();

        if (!$candidature || !$candidature->user) {
            return back()
                ->withInput()
                ->withErrors(['cin' => __('No candidate was found with this CIN number.')]);
        }

        // Vérifier que le candidat est inscrit à cette formation
        $isAssigned = $candidature->trainings()
            ->where('training_id', $session->training_id)
            ->exists();

        if (!$isAssigned) {
            return back()
                ->withInput()
                ->withErrors(['cin' => __('You are not registered for this training.')]);
        }

        return $this->recordAttendance($candidature->user, $session);
    }

    private function recordAttendance($user, TrainingSession $session)
    {
        $training = $session->training;

        // Vérifier que l'utilisateur est bien inscrit à cette formation
        $candidature = $user->candidature;
        if (!$candidature) {
            return response()->view('attendance.error', [
                'message' => __('You do not have an active application file.'),
            ], 403);
        }

        $isAssigned = $candidature->trainings()
            ->where('training_id', $training->id)
            ->exists();

        if (!$isAssigned) {
            return response()->view('attendance.error', [
                'message' => __('You are not registered for this training.'),
            ], 403);
        }

        // Vérifier si déjà présent
        $already = Attendance::where('user_id', $user->id)
            ->where('training_session_id', $session->id)
            ->exists();

        if (!$already) {
            Attendance::create([
                'user_id'             => $user->id,
                'training_session_id' => $session->id,
                'scanned_at'          => now(),
            ]);
        }

        return view('attendance.success', compact('session', 'training', 'already', 'user', 'candidature'));
    }
}
