@php
    $flashItems = [];
    if (session('success')) {
        $flashItems[] = ['type' => 'success', 'message' => session('success')];
    }
    if (session('error')) {
        $flashItems[] = ['type' => 'error', 'message' => session('error')];
    }
    if (session('warning')) {
        $flashItems[] = ['type' => 'warning', 'message' => session('warning')];
    }
    if (session('info')) {
        $flashItems[] = ['type' => 'info', 'message' => session('info')];
    }
    $flashDuration = (int) ($duration ?? 2500);
@endphp

@if (!empty($flashItems))
  @once
    <style>
      .km-flash-stack {
        position: fixed;
        top: max(16px, env(safe-area-inset-top, 0px));
        right: 16px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-width: min(400px, calc(100vw - 24px));
        pointer-events: none;
        font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
      }
      @media (max-width: 640px) {
        .km-flash-stack {
          left: 50%;
          right: auto;
          transform: translateX(-50%);
          width: calc(100vw - 24px);
          max-width: 400px;
        }
      }
      .km-flash-toast {
        pointer-events: auto;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 14px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.35), 0 2px 6px rgba(15, 23, 42, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.16);
        opacity: 0;
        transform: translateY(-10px) scale(0.98);
        transition: opacity 220ms ease, transform 220ms ease;
      }
      .km-flash-toast.show {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
      .km-flash-toast.hide {
        opacity: 0;
        transform: translateY(-10px) scale(0.97);
      }
      .km-flash-toast--success { background: #059669; }
      .km-flash-toast--error { background: #DC2626; }
      .km-flash-toast--warning { background: #D97706; }
      .km-flash-toast--info { background: #012D68; }
      .km-flash-icon {
        width: 22px;
        height: 22px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.2);
        display: grid;
        place-items: center;
        flex-shrink: 0;
      }
      .km-flash-icon svg {
        width: 13px;
        height: 13px;
        stroke: #ffffff;
        fill: none;
        stroke-width: 2.5;
        stroke-linecap: round;
        stroke-linejoin: round;
      }
      .km-flash-close {
        margin-left: auto;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        border: 0;
        background: transparent;
        color: rgba(255, 255, 255, 0.85);
        cursor: pointer;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        font-size: 16px;
        line-height: 1;
      }
      .km-flash-close:hover {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
      }
      @media (prefers-reduced-motion: reduce) {
        .km-flash-toast { transition: none; }
      }
    </style>
  @endonce

  <div class="km-flash-stack" id="kmFlashStack" aria-live="polite">
    @foreach ($flashItems as $item)
      <div class="km-flash-toast km-flash-toast--{{ $item['type'] }}" role="status" data-duration="{{ $flashDuration }}">
        <span class="km-flash-icon" aria-hidden="true">
          @if ($item['type'] === 'success')
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
          @elseif ($item['type'] === 'error')
            <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          @else
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          @endif
        </span>
        <span style="min-width:0;">{{ $item['message'] }}</span>
        <button type="button" class="km-flash-close" aria-label="Tutup notifikasi">&times;</button>
      </div>
    @endforeach
  </div>

  <script>
    (function () {
      const stack = document.getElementById('kmFlashStack');
      if (!stack) return;
      stack.querySelectorAll('.km-flash-toast').forEach((toast) => {
        const ms = Number(toast.dataset.duration || 2500);
        let timer = null;
        const dismiss = () => {
          if (toast.dataset.closing === '1') return;
          toast.dataset.closing = '1';
          toast.classList.remove('show');
          toast.classList.add('hide');
          setTimeout(() => {
            toast.remove();
            if (!stack.children.length) stack.remove();
          }, 240);
        };
        const schedule = () => {
          clearTimeout(timer);
          timer = setTimeout(dismiss, ms);
        };
        requestAnimationFrame(() => toast.classList.add('show'));
        schedule();
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', schedule);
        toast.querySelector('.km-flash-close')?.addEventListener('click', dismiss);
      });
    })();
  </script>
@endif
