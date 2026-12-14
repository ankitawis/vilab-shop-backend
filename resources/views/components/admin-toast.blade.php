@props([
    'position' => 'top-right', // 'top-right', 'top-left', 'bottom-right', 'bottom-left'
])

<script>
    if (typeof window.showToast === 'undefined') {
        window.showToast = function(message, type = 'success', duration = null) {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.style.position = 'fixed';
                
                // Position logic
                @if($position === 'top-left')
                    container.style.top = '24px';
                    container.style.left = '24px';
                @elseif($position === 'bottom-right')
                    container.style.bottom = '24px';
                    container.style.right = '24px';
                @elseif($position === 'bottom-left')
                    container.style.bottom = '24px';
                    container.style.left = '24px';
                @else // top-right
                    container.style.top = '24px';
                    container.style.right = '24px';
                @endif
                
                container.style.zIndex = '999999';
                container.style.display = 'flex';
                container.style.flexDirection = 'column';
                container.style.gap = '10px';
                container.style.pointerEvents = 'none';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.style.pointerEvents = 'auto';
            toast.style.background = 'rgba(15, 23, 42, 0.96)';
            toast.style.backdropFilter = 'blur(12px)';
            toast.style.webkitBackdropFilter = 'blur(12px)';
            toast.style.border = '1px solid rgba(255, 255, 255, 0.12)';
            toast.style.borderRadius = '10px';
            toast.style.padding = '12px 18px';
            toast.style.color = '#ffffff';
            toast.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.35), 0 10px 10px -5px rgba(0, 0, 0, 0.25)';
            toast.style.display = 'flex';
            toast.style.alignItems = 'center';
            toast.style.gap = '12px';
            toast.style.cursor = 'pointer';
            
            // Animation start state
            @if(strpos($position, 'left') !== false)
                toast.style.transform = 'translateX(-140%)';
            @else
                toast.style.transform = 'translateX(140%)';
            @endif
            
            toast.style.transition = 'transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease';
            toast.style.fontFamily = 'Inter, system-ui, -apple-system, sans-serif';
            toast.style.fontSize = '13.5px';
            toast.style.lineHeight = '1.45';
            toast.style.fontWeight = '500';
            toast.style.minWidth = '300px';
            toast.style.maxWidth = '460px';

            let icon = '';
            if (type === 'success') {
                toast.style.borderLeft = '4px solid #10b981';
                icon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="flex-shrink:0;"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#10b981"/></svg>';
            } else if (type === 'error' || type === 'danger') {
                toast.style.borderLeft = '4px solid #ef4444';
                icon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="flex-shrink:0;"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM11 15H9V13H11V15ZM11 11H9V5H11V11Z" fill="#ef4444"/></svg>';
            } else if (type === 'warning') {
                toast.style.borderLeft = '4px solid #f59e0b';
                icon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="flex-shrink:0;"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM11 15H9V13H11V15ZM11 11H9V5H11V11Z" fill="#f59e0b"/></svg>';
            } else {
                toast.style.borderLeft = '4px solid #3b82f6';
                icon = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="flex-shrink:0;"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM11 15H9V13H11V15ZM11 11H9V5H11V11Z" fill="#3b82f6"/></svg>';
            }

            const closeBtn = '<span style="margin-left:auto;padding-left:8px;font-size:18px;line-height:1;color:rgba(255,255,255,0.6);font-weight:400;" title="Dismiss">&times;</span>';
            toast.innerHTML = `${icon} <span style="flex-grow: 1; word-break: break-word;">${message}</span> ${closeBtn}`;
            container.appendChild(toast);

            const removeToast = () => {
                @if(strpos($position, 'left') !== false)
                    toast.style.transform = 'translateX(-140%)';
                @else
                    toast.style.transform = 'translateX(140%)';
                @endif
                toast.style.opacity = '0';
                setTimeout(() => {
                    toast.remove();
                }, 350);
            };

            toast.onclick = removeToast;

            // Trigger slide-in animation
            requestAnimationFrame(() => {
                toast.style.transform = 'translateX(0)';
            });

            // Auto remove: errors stay 5s, others 3.5s
            const autoTime = duration !== null ? duration : (type === 'error' || type === 'danger' ? 5000 : 3500);
            setTimeout(removeToast, autoTime);
        };
    }

    // Auto-display Laravel session flash & validation error toasts on page load
    document.addEventListener('DOMContentLoaded', () => {
        @if (session('success'))
            window.showToast(@json(session('success')), 'success');
        @endif

        @if (session('error'))
            window.showToast(@json(session('error')), 'error');
        @endif

        @if (session('danger'))
            window.showToast(@json(session('danger')), 'danger');
        @endif

        @if (session('warning'))
            window.showToast(@json(session('warning')), 'warning');
        @endif

        @if (session('info'))
            window.showToast(@json(session('info')), 'info');
        @endif

        @if (session('status'))
            window.showToast(@json(session('status')), 'info');
        @endif

        @if (isset($errors) && $errors->any())
            @php
                $allErrors = $errors->all();
                // If error alert is identical to session error, avoid exact duplicate
                $sessionErr = session('error');
            @endphp
            @foreach ($allErrors as $err)
                @if ($err !== $sessionErr)
                    window.showToast(@json($err), 'error');
                @endif
            @endforeach
        @endif
    });
</script>
