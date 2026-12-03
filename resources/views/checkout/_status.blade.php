@switch($status)
    @case('paid')<span class="badge badge-ok">✓ {{ __('Paid') }}</span>@break
    @case('rejected')<span class="badge badge-bad">✗ {{ __('Rejected') }}</span>@break
    @default<span class="badge badge-warn">⏳ {{ __('Pending review') }}</span>
@endswitch
