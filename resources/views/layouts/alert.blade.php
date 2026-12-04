@if (session('success'))
<script>showToast(@json(session('success')), 'success');</script>
@endif

@if (session('error'))
<script>showToast(@json(session('error')), 'error');</script>
@endif

@if (session('warning'))
<script>showToast(@json(session('warning')), 'warning');</script>
@endif

@if (session('info'))
<script>showToast(@json(session('info')), 'info');</script>
@endif