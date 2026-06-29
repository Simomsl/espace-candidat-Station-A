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

            // Notify candidate of presence confirmation
            \App\Models\Notification::send(
                $user->id,
                'training_reminder',
                'Présence confirmée',
                'Votre présence à la séance #' . $session->session_number . ' de la formation "' . $training->title . '" a été validée.'
            );

            // Dynamic timeline: activate step 6 when first attendance is recorded
            if ($candidature) {
                $candidature->getInitializedSteps();
                $step6 = $candidature->timelineSteps()->where('step_number', 6)->first();
                if ($step6 && $step6->status === 'pending') {
                    $step6->update([
                        'status' => 'active',
                        'status_date' => now(),
                        'comment' => 'Participation aux formations en cours — première séance validée.'
                    ]);
                }
            }

            // Check if training completed (all sessions of this training attended)
            if ($training) {
                $sessions = $training->sessions()->pluck('id');
                $total = $sessions->count();
                $attended = $user->attendances()->whereIn('training_session_id', $sessions)->count();
                if ($total > 0 && $attended === $total) {
                    // Generate Attestation automatically!
                    $existing = \App\Models\Attestation::where('user_id', $user->id)
                        ->where('program_id', $training->program_id)
                        ->where('training_id', $training->id)
                        ->first();
                    if (!$existing && $training->program_id) {
                        \App\Models\Attestation::create([
                            'user_id' => $user->id,
                            'program_id' => $training->program_id,
                            'training_id' => $training->id,
                            'uuid' => (string) \Illuminate\Support\Str::uuid(),
                            'hash' => md5($user->id . '-' . $training->program_id . '-' . time()),
                            'issued_at' => now(),
                        ]);

                        \App\Models\Notification::send(
                            $user->id,
                            'feedback_published',
                            'Nouvelle attestation disponible',
                            'Votre attestation de réussite pour la formation "' . $training->title . '" a été générée automatiquement.'
                        );

                        // Sync timeline step "Participation aux formations" -> completed
                        if ($candidature) {
                            $candidature->getInitializedSteps();
                            $step6 = $candidature->timelineSteps()->where('step_number', 6)->first();
                            if ($step6) {
                                $step6->update(['status' => 'completed', 'status_date' => now()]);
                            }

                            // Check if all program trainings are completed -> activate step 7
                            $program = $training->program;
                            if ($program) {
                                $allTrainings = $candidature->trainings()->where('program_id', $program->id)->with('sessions')->get();
                                $allComplete = $allTrainings->every(function ($t) use ($user) {
                                    $sids = $t->sessions->pluck('id');
                                    $total = $sids->count();
                                    $attended = $user->attendances()->whereIn('training_session_id', $sids)->count();
                                    return $total > 0 && $attended === $total;
                                });
                                if ($allComplete) {
                                    $step7 = $candidature->timelineSteps()->where('step_number', 7)->first();
                                    if ($step7 && $step7->status !== 'completed') {
                                        $step7->update([
                                            'status' => 'active',
                                            'status_date' => now(),
                                            'comment' => 'Toutes les formations du programme sont terminées. En attente de validation finale.'
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        return view('attendance.success', compact('session', 'training', 'already', 'user', 'candidature'));
    }
}
