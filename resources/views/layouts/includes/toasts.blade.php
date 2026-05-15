@php
    $normalizeMessage = function ($message) {
        if (is_array($message)) {
            if (isset($message['message']) && is_string($message['message'])) {
                return $message['message'];
            }

            return implode(' ', array_filter(array_map(fn($item) => is_scalar($item) ? (string) $item : null, $message)));
        }

        return is_scalar($message) ? (string) $message : null;
    };

    $toasts = [];

    $flashMap = [
        'success' => 'success',
        'warning' => 'warning',
        'danger' => 'danger',
        'error' => 'danger',
        'status' => 'success',
    ];

    foreach ($flashMap as $flashKey => $type) {
        if (session()->has($flashKey)) {
            $msg = $normalizeMessage(session($flashKey));
            if (!empty($msg)) {
                $toasts[] = ['type' => $type, 'message' => $msg];
            }
        }
    }

    if ($errors->any()) {
        $firstError = $errors->first();
        if (!empty($firstError)) {
            $toasts[] = ['type' => 'danger', 'message' => $firstError];
        }
    }
@endphp

@if (!empty($toasts))
    <style>
        .app-toast-stack {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 99999;
            width: 340px;
            max-width: calc(100vw - 24px);
        }

        .app-toast {
            margin-bottom: 10px;
            border-radius: 8px;
            color: #fff;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .18);
            overflow: hidden;
            animation: appToastIn .25s ease-out;
        }

        .app-toast.success {
            background: #22a06b;
        }

        .app-toast.warning {
            background: #d97706;
        }

        .app-toast.danger {
            background: #dc2626;
        }

        .app-toast-content {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 11px 12px;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 600;
        }

        .app-toast-close {
            margin-left: auto;
            background: transparent;
            border: 0;
            color: rgba(255, 255, 255, .9);
            font-size: 16px;
            line-height: 1;
            padding: 0;
            cursor: pointer;
        }

        .app-toast-progress {
            height: 3px;
            background: rgba(255, 255, 255, .35);
            animation: appToastProgress 4.5s linear forwards;
        }

        @keyframes appToastIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes appToastProgress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }
    </style>

    <div class="app-toast-stack" id="app-toast-stack">
        @foreach ($toasts as $index => $toast)
            <div class="app-toast {{ $toast['type'] }}" data-timeout="4500" id="app-toast-{{ $index }}">
                <div class="app-toast-content">
                    <span>{{ $toast['message'] }}</span>
                    <button type="button" class="app-toast-close" aria-label="Fechar"
                        onclick="window.closeAppToast('app-toast-{{ $index }}')">&times;</button>
                </div>
                <div class="app-toast-progress"></div>
            </div>
        @endforeach
    </div>

    <script>
        (function() {
            window.closeAppToast = function(id) {
                var el = document.getElementById(id);
                if (!el) return;
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                setTimeout(function() {
                    el.remove();
                }, 160);
            };

            var toasts = document.querySelectorAll('.app-toast');
            toasts.forEach(function(toast) {
                var timeout = parseInt(toast.getAttribute('data-timeout') || '4500', 10);
                setTimeout(function() {
                    if (toast.id) {
                        window.closeAppToast(toast.id);
                    } else {
                        toast.remove();
                    }
                }, timeout);
            });
        })();
    </script>
@endif

