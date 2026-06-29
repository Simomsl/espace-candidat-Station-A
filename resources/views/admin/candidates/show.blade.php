@extends('layouts.dashboard')

@section('title', __('Candidate Profile Detail - Station A'))

@section('style')
    <style>
        .candidate-avatar-large {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--gradient-accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .chat-box-admin {
            height: 350px;
            overflow-y: auto;
            padding: 1.25rem;
            background-color: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .message-bubble {
            max-width: 80%;
            margin-bottom: 1.25rem;
            padding: 0.85rem 1.15rem;
            border-radius: 14px;
        }

        /* Outgoing messages (Admin) */
        .message-bubble-outgoing {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .message-bubble-outgoing .message-time {
            color: rgba(255, 255, 255, 0.7);
            text-align: right;
        }

        /* Incoming messages (Candidate) */
        .message-bubble-incoming {
            background-color: white;
            color: #334155;
            margin-right: auto;
            border-bottom-left-radius: 4px;
            border: 1px solid #e2e8f0;
        }

        .message-bubble-incoming .message-time {
            color: #64748b;
        }

        .message-text {
            font-size: 0.95rem;
            line-height: 1.5;
            white-space: pre-line;
        }

        .message-time {
            font-size: 0.75rem;
            margin-top: 0.35rem;
            display: block;
        }
    </style>
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-custom btn-sm rounded-pill px-3 mb-3">
            <i class="fa-solid fa-chevron-left me-2"></i>{{ __('Back to Directory') }}</a>

        <div class="d-flex flex-wrap align-items-center justify-content-between g-3">
            <div class="d-flex align-items-center gap-3">
                <div class="candidate-avatar-large">
                    {{ strtoupper(substr($candidate->name, 0, 2)) }}
                </div>
                <div>
                    <h1 class="fw-bold text-dark mb-1">{{ $candidate->name }}</h1>
                    <p class="text-muted mb-0">{{ __('Applied on:') }} {{ $candidate->created_at->format('F d, Y') }} &bull; {{ __('File ID:') }}
                        #CAND-{{ $candidature->id }}</p>
                </div>
            </div>

            <div>
                @if ($candidature->status === 'pending')
                    <span class="badge-status badge-status-pending"><span
                            class="pulse-dot"></span>{{ __('Pending Selection') }}</span>
                @elseif($candidature->status === 'accepted')
                    <span class="badge-status badge-status-accepted"><i
                            class="fa-solid fa-circle-check"></i>{{ __('Cohort Admitted') }}</span>
                @else
                    <span class="badge-status badge-status-rejected"><i
                            class="fa-solid fa-circle-xmark"></i>{{ __('Declined') }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ======================= -->
        <!-- COLONNE GAUCHE (LISSR)  -->
        <!-- ======================= -->
        <div class="col-lg-6">
            
            <!-- Update Status Card -->
            <div class="card card-premium p-4 mb-4">
                <h4 class="fw-bold text-dark mb-4"><i
                        class="fa-solid fa-square-poll-horizontal text-primary me-2"></i>{{ __('Update Candidature Status') }}
                </h4>

                <form action="{{ route('admin.candidates.updateStatus', $candidate->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('Selection Status') }}</label>
                        <select name="status" class="form-select form-control-premium" required>
                            <option value="pending" {{ $candidature->status === 'pending' ? 'selected' : '' }}>{{ __('Pending (Under Review)') }}</option>
                            <option value="accepted" {{ $candidature->status === 'accepted' ? 'selected' : '' }}>{{ __('Accepted (Cohort Admitted)') }}</option>
                            <option value="rejected" {{ $candidature->status === 'rejected' ? 'selected' : '' }}>{{ __('Declined (Rejected)') }}</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ __('Evaluation Note for Candidate') }}</label>
                        <textarea name="note_admin" class="form-control form-control-premium" rows="4"
                            placeholder="{{ __('This note will be visible to the candidate on their dashboard...') }}">{{ $candidature->note_admin }}</textarea>
                        <div class="form-text text-muted">
                            {{ __('Provide candidates with transparent reasons or requirements.') }}</div>
                    </div>

                    <button type="submit"
                        class="btn btn-gradient w-100 py-2.5 rounded-3 fw-bold">{{ __('Save Pipeline Decision') }}</button>
                </form>
            </div>

            <!-- Program Management Card -->
            @if ($candidature)
                <div class="card card-premium p-4 mb-4">
                    <h4 class="fw-bold text-dark mb-3"><i
                            class="fa-solid fa-graduation-cap text-success me-2"></i>{{ __('Program Assignment') }}
                    </h4>

                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <span
                            class="text-muted small fw-bold text-uppercase d-block mb-1">{{ __('Current Program:') }}</span>
                        @if ($candidature->program)
                            <h5 class="fw-bold text-dark mb-1">{{ $candidature->program->title }}</h5>
                            <p class="text-muted small mb-0">{{ $candidature->program->description }}</p>
                        @else
                            <p class="text-muted small mb-0 italic"><i class="fa-solid fa-info-circle me-1"></i>{{ __('No program assigned yet.') }}</p>
                        @endif
                    </div>

                    <form action="{{ route('admin.candidatures.affecter', $candidature->id) }}" method="POST">
                        @csrf
                        <label
                            class="form-label small fw-semibold text-muted">{{ __('Change or assign a new program:') }}</label>
                        <div class="input-group">
                            <select name="program_id" class="form-select form-control-premium">
                                <option value="">{{ __('-- Choose a program --') }}</option>
                                @foreach ($programmes as $programme)
                                    <option value="{{ $programme->id }}"
                                        {{ $candidature->program_id == $programme->id ? 'selected' : '' }}>
                                        {{ $programme->title }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-gradient px-4 fw-bold">{{ __('Assign') }}</button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Project Proposition Card -->
            <div class="card card-premium p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-lightbulb text-warning me-2"></i>{{ __('Project Details (INDH)') }}
                    </h4>
                    <div>
                        <a href="{{ route('admin.candidature.preview', $candidature->id) }}" class="btn btn-sm btn-outline-success me-2" target="_blank">
                            <i class="fa-solid fa-eye me-1"></i> {{ __('Preview Only') }}
                        </a>
                        <a href="{{ route('admin.candidature.edit', $candidature->id) }}" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-pen-to-square me-1"></i> {{ __('Edit') }}
                        </a>
                    </div>
                </div>

                @if ($candidature)
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label
                                class="text-muted small fw-bold text-uppercase d-block">{{ __('Project Name:') }}</label>
                            <h6 class="fw-bold text-primary">{{ $candidature->project_name ?? 'N/A' }}</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-bold text-uppercase d-block">{{ __('Project Holder:') }}</label>
                            <p class="mb-0">{{ $candidature->full_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small fw-bold text-uppercase d-block">{{ __('CIN:') }}</label>
                            <p class="mb-0">{{ $candidature->cin ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small fw-bold text-uppercase d-block">{{ __('Phone:') }}</label>
                            <p class="mb-0">{{ $candidature->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted small fw-bold text-uppercase d-block">{{ __('Email:') }}</label>
                            <p class="mb-0">{{ $candidature->email ?? 'N/A' }}</p>
                        </div>

                        <div class="col-12">
                            <label
                                class="text-muted small fw-bold text-uppercase d-block">{{ __('Thematics:') }}</label>
                            @if ($candidature->thematics && is_array($candidature->thematics))
                                @foreach ($candidature->thematics as $theme)
                                    <span class="badge bg-secondary me-1">{{ $theme }}</span>
                                @endforeach
                            @else
                                <span class="text-muted small">{{ __('No thematic selected') }}</span>
                            @endif
                        </div>

                        <div class="col-12">
                            <hr>
                            <label
                                class="text-muted small fw-bold text-uppercase d-block">{{ __('Description:') }}</label>
                            <div class="bg-light p-3 rounded border small">{{ $candidature->description }}</div>
                        </div>

                        <div class="col-md-6">
                            <label
                                class="text-muted small fw-bold text-uppercase d-block">{{ __('Legal Status:') }}</label>
                            <span class="badge bg-info text-dark">{{ $candidature->statut_juridique }}</span>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="text-muted small fw-bold text-uppercase d-block">{{ __('Estimated Budget:') }}</label>
                            <p class="fw-bold text-success">{{ $candidature->budget_estimation }}</p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">
                        {{ __('No application found.') }}
                    </div>
                @endif
            </div>

            <!-- Candidate Uploads Card -->
            <div class="card card-premium p-4 mb-4">
                <h4 class="fw-bold text-dark mb-4"><i
                        class="fa-solid fa-folder-open text-cyan me-2"></i>{{ __('Candidate Uploads') }}</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('File Name') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $doc)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fs-4 text-danger"><i class="fa-regular fa-file-pdf"></i></span>
                                            <div>
                                                <span class="fw-bold small text-dark text-truncate d-block" style="max-width: 150px;"
                                                    title="{{ $doc->title }}">{{ $doc->title }}</span>
                                                <small class="text-muted" style="font-size:0.75rem;">{{ $doc->created_at->format('M d, Y H:i') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($doc->status === 'validated')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1">
                                                <i class="fa-solid fa-circle-check me-1"></i>{{ __('Validé') }}
                                            </span>
                                        @elseif($doc->status === 'rejected')
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1" title="{{ $doc->rejection_reason }}">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>{{ __('Rejeté') }}
                                            </span>
                                            @if($doc->rejection_reason)
                                                <small class="d-block text-muted small mt-1" style="font-size:0.7rem;">Raison: {{ $doc->rejection_reason }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2.5 py-1">
                                                <i class="fa-solid fa-clock me-1"></i>{{ __('En attente') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            <a href="{{ asset('storage/' . $doc->file) }}" target="_blank"
                                                class="btn btn-outline-custom btn-sm rounded-circle me-1" title="{{ __('Download') }}">
                                                <i class="fa-solid fa-download"></i>
                                            </a>

                                            @if($doc->status !== 'validated')
                                                <form action="{{ route('admin.documents.validate', $doc->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="validated">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-2" style="font-size:0.75rem;" title="{{ __('Validate') }}">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($doc->status !== 'rejected')
                                                <button type="button" class="btn btn-sm btn-danger rounded-pill px-2" style="font-size:0.75rem;" data-bs-toggle="collapse" data-bs-target="#rejectForm-{{ $doc->id }}" title="{{ __('Reject') }}">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            @endif
                                        </div>

                                        <div class="collapse mt-2 text-start" id="rejectForm-{{ $doc->id }}">
                                            <form action="{{ route('admin.documents.validate', $doc->id) }}" method="POST" class="p-2 border rounded bg-light">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <label class="form-label small fw-bold text-muted" style="font-size:0.7rem;">{{ __('Motif de rejet :') }}</label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="rejection_reason" class="form-control" placeholder="Raison..." required>
                                                    <button type="submit" class="btn btn-danger btn-sm">{{ __('OK') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">
                                        <i class="fa-solid fa-hourglass-empty fs-3 mb-2 d-block"></i>{{ __('No support credentials submitted yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ======================= -->
        <!-- COLONNE DROITE (LIMN)   -->
        <!-- ======================= -->
        <div class="col-lg-6">

            <!-- Timeline Management Card -->
            <div class="card card-premium p-4 mb-4">
                <h4 class="fw-bold text-dark mb-3"><i class="fa-solid fa-map-location-dot text-warning me-2"></i>{{ __('Gérer la Timeline') }}</h4>
                <p class="text-muted small mb-3">{{ __('Mettez à jour manuellement chaque étape de la timeline du candidat avec des commentaires.') }}</p>
                
                <form action="{{ route('admin.candidates.updateTimeline', $candidate->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('Étape à modifier') }}</label>
                        <select name="step_number" class="form-select form-control-premium" required>
                            <option value="1">{{ __('1. Candidature soumise') }}</option>
                            <option value="2">{{ __('2. Affectation à un programme') }}</option>
                            <option value="3">{{ __('3. Dossier en cours d’analyse') }}</option>
                            <option value="4">{{ __('4. Entretien programmé (si applicable)') }}</option>
                            <option value="5">{{ __('5. Candidature acceptée ou refusée') }}</option>
                            <option value="6">{{ __('6. Participation aux formations') }}</option>
                            <option value="7">{{ __('7. Programme terminé') }}</option>
                        </select>
                    </div>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('Statut') }}</label>
                            <select name="status" class="form-select form-control-premium" required>
                                <option value="pending">{{ __('En attente (Pending)') }}</option>
                                <option value="active">{{ __('En cours (Active)') }}</option>
                                <option value="completed">{{ __('Terminé (Completed)') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">{{ __('Date de changement') }}</label>
                            <input type="datetime-local" name="status_date" class="form-control form-control-premium">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">{{ __('Commentaire / Feedback de l\'étape') }}</label>
                        <textarea name="comment" class="form-control form-control-premium" rows="2" placeholder="Ex: Entretien fixé pour le 15 juin à 14h..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-gradient btn-sm w-100 py-2 fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('Mettre à jour l\'étape') }}</button>
                </form>
            </div>

            <!-- Training Progress Card -->
            @if($trainingProgress->isNotEmpty())
                <div class="card card-premium p-4 mb-4">
                    <h4 class="fw-bold text-dark mb-3">
                        <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>{{ __('Training Progress') }}
                    </h4>
                    @foreach($trainingProgress as $t)
                        @php $p = $t->progress; @endphp
                        <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom mb-2' : '' }}">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small text-dark">{{ $t->title }}</div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <div class="flex-grow-1" style="height:6px;background:#e5e7eb;border-radius:999px;overflow:hidden;max-width:200px">
                                        <div style="width:{{ $p['pct'] }}%;height:100%;background:{{ $p['pct'] == 100 ? '#22c55e' : '#6366f1' }};border-radius:999px"></div>
                                    </div>
                                    <span class="fw-bold small {{ $p['pct'] == 100 ? 'text-success' : 'text-dark' }}">{{ $p['pct'] }}%</span>
                                    <span class="badge bg-{{ $p['attended'] == $p['total'] ? 'success' : 'warning' }} bg-opacity-10 text-{{ $p['attended'] == $p['total'] ? 'success' : 'warning' }} rounded-pill" style="font-size:0.7rem">
                                        {{ $p['attended'] }}/{{ $p['total'] }}
                                    </span>
                                </div>
                            </div>
                            <a href="{{ route('admin.trainings.show', $t->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size:0.75rem">
                                <i class="fa-solid fa-eye me-1"></i>{{ __('Details') }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Attestation Manual Generator Card -->
            @if ($candidature && $candidature->program_id)
                <div class="card card-premium p-4 mb-4">
                    <h4 class="fw-bold text-dark mb-3"><i class="fa-solid fa-award text-success me-2"></i>{{ __('Délivrer une Attestation') }}</h4>
                    <p class="text-muted small mb-3">{{ __('Générez manuellement une attestation officielle de réussite au programme ou à une formation spécifique.') }}</p>
                    
                    <form action="{{ route('admin.candidates.generateAttestation', $candidate->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="program_id" value="{{ $candidature->program_id }}">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">{{ __('Type d\'attestation') }}</label>
                            <select name="training_id" class="form-select form-control-premium">
                                <option value="">{{ __('Attestation Globale (Pour le Programme)') }}</option>
                                @foreach($candidature->trainings as $tr)
                                    <option value="{{ $tr->id }}">{{ __('Formation : ') }}{{ $tr->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-success btn-sm w-100 py-2 fw-bold"><i class="fa-solid fa-certificate me-1"></i>{{ __('Générer l\'attestation') }}</button>
                    </form>
                </div>
            @endif

            <!-- Founder Discussion Card -->
            <div class="card card-premium p-4 mb-4">
                <h4 class="fw-bold text-dark mb-3"><i
                        class="fa-regular fa-comments text-warning me-2"></i>{{ __('Founder Discussion') }}</h4>

                <div class="chat-box-admin mb-3" id="chat-window-admin">
                    @forelse($messages as $msg)
                        @if ($msg->sender_id === auth()->id())
                            <div class="message-bubble message-bubble-outgoing">
                                <div class="message-text">{{ $msg->message }}</div>
                                <span class="message-time">{{ $msg->created_at->format('M d, H:i') }}</span>
                            </div>
                        @else
                            <div class="message-bubble message-bubble-incoming">
                                <div class="message-text">{{ $msg->message }}</div>
                                <span class="message-time">{{ $msg->created_at->format('M d, H:i') }}</span>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-5 text-muted small">
                            <i
                                class="fa-solid fa-comments fs-3 mb-2 d-block"></i>{{ __('No chat transactions. Start the thread by posting below.') }}
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('admin.candidates.sendMessage', $candidate->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="message" class="form-control form-control-premium"
                            placeholder="{{ __('Send a quick chat message...') }}" required autocomplete="off">
                        <button type="submit" class="btn btn-gradient px-3">{{ __('Send') }}</button>
                    </div>
                </form>
            </div>

            <!-- Private Feedback Card -->
            <div class="card card-premium p-4">
                <h4 class="fw-bold text-dark mb-3"><i
                        class="fa-solid fa-user-graduate text-primary me-2"></i>{{ __('Submit Private Feedback') }}</h4>

                <form action="{{ route('admin.candidates.storeFeedback', $candidate->id) }}" method="POST"
                    class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <textarea name="message" class="form-control form-control-premium" rows="3"
                            placeholder="{{ __('Provide detailed comments, product critiques, or mentorship guidelines...') }}" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">
                        <i class="fa-solid fa-share me-1"></i>{{ __('Publish Feedback') }}</button>
                </form>

                <h5 class="fw-bold text-dark mb-3">{{ __('Feedback Logs') }}</h5>
                <div class="d-flex flex-column gap-3"
                    style="max-height: 250px; overflow-y: auto; padding-right: 0.25rem;">
                    @forelse($feedbacks as $fb)
                        <div class="p-3 border rounded-3 bg-light bg-opacity-50">
                            <p class="text-muted small mb-2" style="white-space: pre-line;">"{{ $fb->message }}"</p>
                            <div class="d-flex align-items-center justify-content-between border-top pt-2"
                                style="font-size: 0.75rem;">
                                <span class="fw-bold text-dark"><i
                                        class="fa-solid fa-user-shield me-1"></i>{{ $fb->created_by }}</span>
                                <span class="text-muted"><i
                                        class="fa-regular fa-clock me-1"></i>{{ $fb->created_at->format('M d, H:i') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">{{ __('No advisors comments registered yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatWindow = document.getElementById('chat-window-admin');
            if (chatWindow) {
                chatWindow.scrollTop = chatWindow.scrollHeight;
            }
        });
    </script>
@endsection

