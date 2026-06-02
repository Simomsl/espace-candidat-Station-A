@extends('layouts.dashboard')

@section('title', __('Direct Chat - Station A'))

@section('style')
<style>
    .chat-box {
        height: 480px;
        overflow-y: auto;
        padding: 1.5rem;
        background-color: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .message-bubble {
        max-width: 70%;
        margin-bottom: 1.5rem;
        padding: 1rem 1.25rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        position: relative;
    }

    /* Outgoing messages (Candidate) */
    .message-bubble-outgoing {
        background: var(--gradient-accent);
        color: #0a0a0a;
        margin-left: auto;
        border-bottom-right-radius: 4px;
        border: 1px solid rgba(0, 0, 0, 0.08);
    }

    .message-bubble-outgoing .message-time {
        color: rgba(0, 0, 0, 0.55);
        text-align: right;
    }

    /* Incoming messages (Admin) */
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
        font-size: 0.98rem;
        line-height: 1.5;
        word-wrap: break-word;
        white-space: pre-line;
    }

    .message-time {
        font-size: 0.75rem;
        margin-top: 0.4rem;
        display: block;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Administrator Communications') }}</h1>
    <p class="text-muted">{{ __('Chat directly with the incubator selection committee to answer questions or discuss requirements.') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-premium p-4">
            <div class="d-flex align-items-center gap-3 border-bottom pb-3 mb-4">
                <div class="width-48 height-48 rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold fs-5">{{ __('AD') }}</div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">{{ __('Platform Selection Board') }}</h5>
                    <small class="text-success"><i class="fa-solid fa-circle me-1 animate-pulse" style="font-size: 0.65rem;"></i>{{ __('Incubator Selection Committee') }}</small>
                </div>
            </div>

            @if(isset($error))
                <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 text-center">
                    <i class="fa-solid fa-user-slash fs-2 mb-3"></i>
                    <h5>{{ $error }}</h5>
                </div>
            @else
                <!-- Chat Window -->
                <div class="chat-box mb-4" id="chat-window">
                    @forelse($messages as $msg)
                        @if($msg->sender_id === auth()->id())<!-- Candidate outgoing -->
                            <div class="message-bubble message-bubble-outgoing">
                                <div class="message-text">{{ $msg->message }}</div>
                                <span class="message-time"><i class="fa-solid fa-check-double me-1"></i>{{ $msg->created_at->format('M d, H:i') }}</span>
                            </div>
                        @else
                            <!-- Admin incoming -->
                            <div class="message-bubble message-bubble-incoming">
                                <div class="message-text">{{ $msg->message }}</div>
                                <span class="message-time"><i class="fa-regular fa-clock me-1"></i>{{ $msg->created_at->format('M d, H:i') }}</span>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-5 my-5 text-muted">
                            <i class="fa-regular fa-comments fs-1 mb-3 text-slate-300"></i>
                            <h5 class="fw-bold text-dark">{{ __('Start a Conversation') }}</h5>
                            <p class="mb-0 max-width-400 mx-auto small">{{ __('Type your first message below to introduce your project to the incubator selection committee.') }}</p>
                        </div>
                    @endforelse
                </div>

                <!-- Chat Footer input form -->
                <form action="{{ route('candidate.messages.store') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="message" class="form-control form-control-premium py-3" placeholder="{{ __('Type a message...') }}" required autocomplete="off">
                        <button type="submit" class="btn btn-gradient px-4">
                            <i class="fa-solid fa-paper-plane me-2"></i>{{ __('Send') }}</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Proactively scroll chat container to the bottom on load
    document.addEventListener('DOMContentLoaded', function () {
        const chatWindow = document.getElementById('chat-window');
        if (chatWindow) {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }
    });
</script>
@endsection
